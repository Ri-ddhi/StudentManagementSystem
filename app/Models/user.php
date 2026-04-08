<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory;
    
    protected $primaryKey = 'user_id';
    protected $fillable = ['email', 'password_hash', 'role', 'contact_number'];
    protected $hidden = ['password_hash'];
    
    public function student()
    {
        return $this->hasOne(Student::class, 'user_id');
    }
    
    public function teacher()
    {
        return $this->hasOne(Teacher::class, 'user_id');
    }
}