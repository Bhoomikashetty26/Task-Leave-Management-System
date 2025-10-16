<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserTask extends Model
{
    //protected $table = 'user_tasks'; // Set this to the correct table name if different
    use HasFactory;
    protected $fillable = [
        'title', 'description', 'status', 'assigned_to', 'created_by','priority'
    ];
    public $timestamps = true;

    // Relationship: The user this task is assigned to
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    // Relationship: The admin who created this task
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}