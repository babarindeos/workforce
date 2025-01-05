<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = ['cell_id', 'name', 'start_date', 'end_date', 'budget', 'currency', 'participation_type', 'user_id'];
}
