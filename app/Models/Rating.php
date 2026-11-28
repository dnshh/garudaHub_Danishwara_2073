<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = ['project_id', 'klien_id', 'developer_id', 'skor', 'ulasan'];

    public function project()   { return $this->belongsTo(Project::class); }
    public function klien()     { return $this->belongsTo(User::class, 'klien_id'); }
    public function developer() { return $this->belongsTo(User::class, 'developer_id'); }
}

