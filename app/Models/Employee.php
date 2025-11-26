<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Employee extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = [
        'password',
        'remember_token',];

    // Relationship: Employee has many attendances
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // Relationship: Employee has many leaves
    public function leaves()
    {
        return $this->hasMany(Leave::class);
    }
}
