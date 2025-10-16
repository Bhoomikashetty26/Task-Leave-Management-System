<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEmployeeDetailsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->date('date_of_joining')->nullable();
            $table->string('employment_type')->nullable(); // e.g., Full-time, Part-time
            $table->string('work_location')->nullable();   // Branch or location
            $table->string('reporting_manager')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('account_holder_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('ifsc_code')->nullable();       // You can change to swift_code if international
            $table->string('salary_structure')->nullable();
            $table->string('pf_number')->nullable();       // Provident Fund number or UAN
            $table->string('esi_number')->nullable();      // Employee State Insurance number
        });
    }
    
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'date_of_joining',
                'employment_type',
                'work_location',
                'reporting_manager',
                'bank_name',
                'account_holder_name',
                'account_number',
                'ifsc_code',
                'salary_structure',
                'pf_number',
                'esi_number'
            ]);
        });
    }
    
}
