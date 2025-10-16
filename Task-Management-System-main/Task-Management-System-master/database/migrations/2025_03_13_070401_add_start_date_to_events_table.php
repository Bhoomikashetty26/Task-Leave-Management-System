<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStartDateToEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('title')->after('id'); // Adding title column
            $table->string('color')->nullable()->after('title'); // Adding color column
            $table->dateTime('start_date')->nullable()->after('color'); // Adding start_date column
        });
    }
    
    public function down()
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['title', 'color', 'start_date']); // Dropping all added columns
        });
    }
    
}
