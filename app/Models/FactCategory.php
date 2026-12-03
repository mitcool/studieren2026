<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FactCategory extends Model
{
    use HasFactory;
    protected $table = 'fact_categories';
    public $timestamps = false;
}
