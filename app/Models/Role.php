<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'is_super_admin',
        'can_access_admin',
        'can_access_accounting',
        'permissions',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_super_admin' => 'boolean',
            'can_access_admin' => 'boolean',
            'can_access_accounting' => 'boolean',
            'permissions' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function admins(): HasMany
    {
        return $this->hasMany(Admin::class, 'role_id');
    }
}
