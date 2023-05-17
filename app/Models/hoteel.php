<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class hoteel extends Model
{
    use HasFactory;
    protected $fillable=['name','ville',
    'nbretoile','address','email','phone','img'];
}
