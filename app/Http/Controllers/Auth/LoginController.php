<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\Lockout;
use App\Models\LoginAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function create() { return view('auth.login'); }

    public function store(Request $request)
    {
        $data = $request->validate(['email' => 'required|email|max:255', 'password' => 'required|string']);
        $email = Str::lower($data['email']);
        $ip = $request->ip();
        $max = 5;
        $decay = 60;
        $key = 'login:'.sha1($email.'|'.$ip);   // un compte depuis une IP
        $ipKey = 'login-ip:'.sha1($ip);         // une IP qui essaie beaucoup de comptes

        foreach ([[$key, $max], [$ipKey, $max * 4]] as [$k, $limit]) {
            if (RateLimiter::tooManyAttempts($k, $limit)) {
                $this->log($email, $ip, 'blocked');
                return $this->locked(RateLimiter::availableIn($k));
            }
        }

        // un compte désactivé est refusé avec le même message
        if (Auth::attemptWhen(['email' => $email, 'password' => $data['password']], fn ($user) => $user->is_active)) {
            RateLimiter::clear($key);
            $request->session()->regenerate();   // contre la fixation de session
            $request->user()->forceFill(['last_login_at' => now()])->save();
            $this->log($email, $ip, 'success', $request->user()->id);
            return redirect()->intended('/home');
        }

        RateLimiter::hit($key, $decay);
        RateLimiter::hit($ipKey, $decay);
        $this->log($email, $ip, 'failed');

        if (RateLimiter::tooManyAttempts($key, $max)) {
            // le blocage dure $decay secondes à partir du dernier échec
            RateLimiter::clear($key);
            RateLimiter::increment($key, $decay, $max);
            Lockout::create(['email' => $email, 'ip_address' => $ip, 'locked_until' => now()->addSeconds($decay)]);
            return $this->locked($decay);
        }

        return back()->onlyInput('email')->withErrors(['email' => 'Email ou mot de passe incorrect.']);
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    private function locked(int $seconds)
    {
        return response()->view('auth.locked', ['seconds' => $seconds], 429);
    }

    private function log(string $email, string $ip, string $status, ?int $userId = null): void
    {
        LoginAttempt::create(['user_id' => $userId, 'email' => $email, 'ip_address' => $ip, 'status' => $status]);
    }
}
