<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    use HasFactory;

    // Define the connection to the 'leave_management' database
    // protected $connection = 'mysql_leave';

    // Table name (if different from the plural form)
    protected $table = 'leave_requests';
    
    // Specify the attributes for mass assignment
    protected $fillable = [
        'leave_type', 'from_date', 'to_date', 'duration', 'status','document','user_id','reason', 'comment'
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
