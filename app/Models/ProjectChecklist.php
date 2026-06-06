<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectChecklist extends Model
{
    use HasFactory;

    protected $fillable = [
        'cell_id',
        'project_id',
        'item',
        'checked',
        'user_id'
    ];
}
