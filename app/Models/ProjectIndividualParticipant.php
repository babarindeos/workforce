<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectIndividualParticipant extends Model
{
    use HasFactory;

    protected $fillable = ['cell_id', 'project_id', 'user_id'];

    public function participant()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
