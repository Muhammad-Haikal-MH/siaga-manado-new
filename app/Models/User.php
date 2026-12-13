<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_MASYARAKAT = 'masyarakat';

    public const ROLE_ADMIN_SIAGAMANADO = 'admin_siagamanado';

    public const ROLE_PETUGAS_BPBD = 'petugas_bpbd';

    public const ROLE_PETUGAS = self::ROLE_PETUGAS_BPBD;

    public const ROLE_ADMIN_BPBD = 'admin_bpbd';

    public const ROLES = [
        self::ROLE_MASYARAKAT,
        self::ROLE_ADMIN_SIAGAMANADO,
        self::ROLE_PETUGAS_BPBD,
        self::ROLE_ADMIN_BPBD,
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'unit',
        'avatar_path',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN_SIAGAMANADO => 'admin.dashboard',
            self::ROLE_PETUGAS_BPBD => 'petugas.dashboard',
            self::ROLE_ADMIN_BPBD => 'bpbd.dashboard',
            default => 'home',
        };
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN_SIAGAMANADO => 'Admin SiagaManado',
            self::ROLE_PETUGAS_BPBD => 'Petugas TRC BPBD',
            self::ROLE_ADMIN_BPBD => 'Admin BPBD',
            default => 'Masyarakat',
        };
    }

    public function shortName(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));

        return $parts ? (string) end($parts) : $this->name;
    }

    public function initials(): string
    {
        $parts = array_values(array_filter(preg_split('/\s+/', trim($this->name)) ?: []));

        if (count($parts) >= 2) {
            return strtoupper(substr($parts[0], 0, 1).substr(end($parts), 0, 1));
        }

        return strtoupper(substr($this->name, 0, 2) ?: 'U');
    }
}
