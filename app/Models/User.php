<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'username', 'email', 'password', 'department', 'status', 'last_login_at'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'last_login_at' => 'datetime', 'password' => 'hashed'];
    }

    public function isAdmin(): bool { return $this->department === 'admin'; }
    public function isPpic(): bool { return $this->department === 'ppic'; }
    public function isProduksi(): bool { return $this->department === 'produksi'; }
    public function isActive(): bool { return $this->status === 'active'; }

    public function departmentLabel(): string
    {
        return ['admin' => 'Admin', 'ppic' => 'PPIC', 'produksi' => 'Produksi'][$this->department] ?? $this->department;
    }

    public function statusLabel(): string
    {
        return ['active' => 'Aktif', 'inactive' => 'Nonaktif', 'pending' => 'Menunggu'][$this->status] ?? $this->status;
    }
}
