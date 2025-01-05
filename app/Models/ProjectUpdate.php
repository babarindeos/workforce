<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectUpdate extends Model
{
    use HasFactory;

    protected $fillable = ['cell_id', 'project_id', 'user_id', 'message', 'file', 'filesize', 'filetype'];

    public function sender()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
