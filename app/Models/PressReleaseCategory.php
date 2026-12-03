<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PressReleaseCategory extends Model
{
    use HasFactory;
    protected $table = 'press_release_categories';
    public $timestamps = false;
}
