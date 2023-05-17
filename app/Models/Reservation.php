<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;
    protected $fillable=['name','villeH',
    'hotel','numagent','address','email','phone','date1','date2','nbrperso']; 
}
