<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;

    protected $primaryKey = 'profile_id';

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'email',
        'contact_number',
        'address',
        'sex',
        'type',
        'suffix',
    ];

    // ✔ correct: user belongs to a profile
    public function user()
    {
        return $this->hasOne(User::class, 'profile_id', 'profile_id');
    }
}
