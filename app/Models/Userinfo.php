<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Userinfo extends Model
{
    protected $fillable = [
        'name',
        'gender',
        'address',
        'email',
        'phone',
    ];
}
