<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'name',
        'email',
        'phone',     // ✅ PHONE
        'role',      // ✅ ROLE (admin/agent/user)
        'password',
    ];

    /**
     * Hidden fields
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast attributes
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /*
    |--------------------------------------------------------------------------
    | ROLE HELPERS (VERY IMPORTANT)
    |--------------------------------------------------------------------------
    */

    // Check Admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Check Agent
    public function isAgent()
    {
        return $this->role === 'agent';
    }

    // Check User
    public function isUser()
    {
        return $this->role === 'user';
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS (Real Estate)
    |--------------------------------------------------------------------------
    */

    // Agent -> Properties
    public function properties()
    {
        return $this->hasMany(Property::class, 'agent_id');
    }
}