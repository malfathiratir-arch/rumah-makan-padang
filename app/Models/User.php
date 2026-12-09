<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'email_verified_at', 'google_id', 'avatar', 'password', 'is_admin', 'admin_app_token'])]
#[Hidden(['password', 'remember_token', 'admin_app_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function ensureAdminAppToken(): string
    {
        $deterministic = self::deterministicAdminTokenForEmail((string) $this->email);

        if ($this->admin_app_token !== $deterministic) {
            $this->forceFill([
                'admin_app_token' => $deterministic,
            ])->save();
        }

        return $deterministic;
    }

    public static function deterministicAdminTokenForEmail(string $email): string
    {
        return 'k99adm_'.substr(
            hash_hmac('sha256', 'kapau99-admin-poll:'.strtolower(trim($email)), (string) config('app.key')),
            0,
            48
        );
    }
}
