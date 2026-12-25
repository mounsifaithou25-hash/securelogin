<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Lockout extends Model
{
    protected $fillable = ['email', 'ip_address', 'locked_until'];
    protected function casts(): array { return ['locked_until' => 'datetime']; }
}
