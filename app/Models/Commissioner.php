<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class commissioner extends Model
{

public $incrementing = false; // Because you are using custom IDs
protected $keyType = 'string';

protected $fillable = [
    'name', 'gender', 'dob', 'created_at',
    'lavels', 'position', 
];
    use HasFactory;
}
