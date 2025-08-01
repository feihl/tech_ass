<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    protected $table = 'name';
    protected $fillable = ['first_name', 'last_name'];
    public $timestamps = false;
}