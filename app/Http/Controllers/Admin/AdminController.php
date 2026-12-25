<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Lockout;
use App\Models\LoginAttempt;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'stats' => [
                'Utilisateurs' => User::count(),
                'Connexions réussies' => LoginAttempt::where('status', 'success')->count(),
                'Tentatives échouées' => LoginAttempt::where('status', 'failed')->count(),
                'Comptes bloqués' => Lockout::where('locked_until', '>', now())->distinct()->count('email'),
            ],
            'attempts' => LoginAttempt::latest('id')->limit(10)->get(),
        ]);
    }
    public function attempts(Request $request)
    {
        $attempts = LoginAttempt::latest('id')
            ->when($request->query('email'), fn ($q, $email) => $q->where('email', $email))
            ->paginate(20)->withQueryString();
        return view('admin.attempts', compact('attempts'));
    }
    public function users()
    {
        return view('admin.users', ['users' => User::orderBy('id')->paginate(15)]);
    }
    public function update(Request $request, User $user)
    {
        abort_if($user->is($request->user()), 403);  // pas de modification de soi-même
        $data = $request->validate(['action' => 'required|in:toggle,role']);
        $user->forceFill($data['action'] === 'toggle'
            ? ['is_active' => ! $user->is_active]
            : ['role' => $user->isAdmin() ? 'user' : 'admin'])->save();
        return back()->with('ok', 'Compte mis à jour.');
    }
}
