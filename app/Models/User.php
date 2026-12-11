<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the roles associated with the user.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    /**
     * Get the student profile associated with the user.
     */
    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    /**
     * Get the worker profile associated with the user.
     */
    public function worker(): HasOne
    {
        return $this->hasOne(Worker::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function hasRoleName(array $names): bool
    {
        $lowerNames = array_map(fn ($n) => strtolower($n), $names);
        return $this->roles->contains(function ($role) use ($lowerNames) {
            $slug = strtolower((string) ($role->slug ?? ''));
            $name = strtolower((string) ($role->name ?? ''));
            return in_array($slug, $lowerNames, true) || in_array($name, $lowerNames, true);
        });
    }

    public function hasPermissionSlug(string $slug): bool
    {
        $target = strtolower($slug);
        foreach ($this->roles as $role) {
            if (method_exists($role, 'permissions')) {
                $perms = $role->permissions;
                if ($perms && $perms->contains(function ($perm) use ($target) {
                    $pSlug = strtolower((string) ($perm->slug ?? ''));
                    $pName = strtolower((string) ($perm->name ?? ''));
                    return $pSlug === $target || $pName === $target;
                })) {
                    return true;
                }
            }
        }
        return false;
    }

    public function canAccessActivityLogs(): bool
    {
        return $this->hasRoleName(['admin', 'super-admin', 'super admin', 'administrator'])
            || $this->hasPermissionSlug('view-activity-logs')
            || $this->hasPermissionSlug('activity-logs.view')
            || $this->hasPermissionSlug('manage-settings');
    }
}
