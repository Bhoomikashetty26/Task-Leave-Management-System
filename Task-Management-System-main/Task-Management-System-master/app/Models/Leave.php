<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    use HasFactory;

    // Define the table associated with the model (if different from the default naming convention)
    protected $table = 'leaves';

    // Define which attributes are mass assignable
    protected $fillable = ['title', 'start', 'color'];

    // You can also define the connection name if you are using a different database connection
    // protected $connection = 'mysql_leave';

    // Define the date attributes to be treated as Carbon instances
    protected $dates = ['start'];

    // If you want to add any other methods or relationships, you can add them here
}
