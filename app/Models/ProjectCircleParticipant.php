<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectCircleParticipant extends Model
{
    use HasFactory;

    protected $fillable = ['cell_id', 'project_id', 'circle'];

    public function cell()
    {
        return $this->belongsTo(Cell::class, 'cell_id', 'id');
    }

    public function project_circle()
    {
        return $this->belongsTo(Cell::class, 'circle', 'id');
    }
}
