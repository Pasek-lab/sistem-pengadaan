<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    // field yang diisi
    protected $fillable = ['username', 'name', 'email', 'password', 'category', 'identitas', 'last_login', 'is_login', 'attempts', 'status'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = ['password', 'remember_token'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login' => 'datetime',
            'is_login' => 'boolean',
            'status' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function roleUnitAssignments()
    {
        return $this->hasMany(RoleUnitAssignment::class, 'user_id')->with(['role', 'unit']);
    }

    public function vendor()
    {
        // Asumsi foreign key di tabel 'vendor' adalah 'user_id'
        return $this->hasOne(Vendor::class, 'user_id');
    }
}
