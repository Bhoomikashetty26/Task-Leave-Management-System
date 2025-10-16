<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEducationAndExperienceToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->json('secondary_education')->nullable();
        $table->json('higher_secondary_education')->nullable();
        $table->json('undergraduate_education')->nullable();
        $table->json('post_graduate_education')->nullable();
        $table->json('work_experience')->nullable();
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn([
            'secondary_education',
            'higher_secondary_education',
            'undergraduate_education',
            'post_graduate_education',
            'work_experience',
        ]);
    });
}

}
