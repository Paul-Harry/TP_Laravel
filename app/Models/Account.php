<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'cnic',
        'account_no',
        'account_type',
        'city',
        'address',
        'email',
        'password',
        'balance',
        'source',
        'contact',
        //'photo',
    ];

    // Masquer le mot de passe si nécessaire
    protected $hidden = [
        'password',
    ];
}
