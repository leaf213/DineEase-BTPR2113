<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';

    protected $primaryKey = 'user_id';

    public const UPDATED_AT = null;

    protected $fillable = [
        'full_name',
        'email',
        'password_hash',
        'phone',
        'role',
    ];

    protected $hidden = [
        'password_hash',
    ];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'user_id', 'user_id');
    }
}
