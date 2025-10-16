<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExtendedFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('marital_status')->nullable();
        $table->string('father_name')->nullable();
        $table->string('mother_name')->nullable();
        $table->string('alt_phone')->nullable();
        $table->text('present_address')->nullable();
        $table->text('permanent_address')->nullable();
        $table->string('pan_number')->nullable();
        $table->string('aadhar_number')->nullable();
        $table->string('passport_number')->nullable();
        $table->string('driving_license')->nullable();
        $table->string('voter_id_number')->nullable();
        $table->string('resume_file')->nullable();
        $table->string('address_proof_file')->nullable();
        $table->string('offer_letter_file')->nullable();
        $table->string('highest_qualification')->nullable();
        $table->string('university')->nullable();
        $table->year('year_of_passing')->nullable();
        $table->string('previous_employer')->nullable();
        $table->string('total_experience')->nullable();
        $table->string('relevant_experience')->nullable();
        $table->string('blood_group')->nullable();
        $table->text('medical_condition')->nullable();
        $table->string('emergency_contact_name')->nullable();
        $table->string('emergency_contact_relationship')->nullable();
        $table->string('emergency_contact_number')->nullable();
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn([
            'marital_status',
            'father_name',
            'mother_name',
            'alt_phone',
            'present_address',
            'permanent_address',
            'pan_number',
            'aadhar_number',
            'passport_number',
            'driving_license',
            'voter_id_number',
            'resume_file',
            'address_proof_file',
            'offer_letter_file',
            'highest_qualification',
            'university',
            'year_of_passing',
            'previous_employer',
            'total_experience',
            'relevant_experience',
            'blood_group',
            'medical_condition',
            'emergency_contact_name',
            'emergency_contact_relationship',
            'emergency_contact_number',
        ]);
    });
}

}
