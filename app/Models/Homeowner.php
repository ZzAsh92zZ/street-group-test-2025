<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Homeowner extends Model
{
    use SoftDeletes, HasFactory;
    protected $fillable = ['title', 'first_name', 'initial', 'last_name'];
}
