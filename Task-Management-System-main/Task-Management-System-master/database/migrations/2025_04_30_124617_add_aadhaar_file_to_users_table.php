<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAadhaarFileToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('aadhaar_file', 255)->nullable(); // You can adjust the column type and size
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('aadhaar_file');
    });
}

}
