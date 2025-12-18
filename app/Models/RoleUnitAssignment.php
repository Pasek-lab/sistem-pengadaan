<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

class RoleUnitAssignment extends Model
{
    protected $table = 'role_unit_assignment';
    
    protected $fillable = [
        'user_id',
        'master_unit_id',
        'role_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function unit()
    {
        return $this->belongsTo(MasterUnit::class, 'master_unit_id');
    }
}
