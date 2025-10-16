<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    // Specify the table name if it’s not the default 'projects'
    protected $table = 'projects';

    // Specify the fillable fields (columns that can be mass-assigned)
    protected $fillable = [
        'project_name', 
        'start_date', 
        'status',
    ];

    // Optionally, if you have any relationships with other tables, you can define them here
    // For example, if a project has many tasks:
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
