<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $fillable = [
        'title', 'description', 'status', 'assigned_to', 'created_by','priority','start', 'end','created_at','end_time','accepted_at','paused_at','total_time','start_time','completed_at','project_name','project_name'    
    ];
    public $timestamps = true;

    // Relationship: The user this task is assigned to
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to','id','name');
    }

    // Relationship: The admin who created this task
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function createdAt(){
        return $this->belongsTo(User::class, 'created_at');
    }
    protected $dates = ['created_at'];
    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
    // ✅ Correct
public function project()
{
    return $this->belongsTo(Project::class, 'project_name', 'id');
}

    



}
