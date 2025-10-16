<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::dropIfExists('data'); // Deletes the table
    }

    public function down() {
        // Optional: Recreate the table if rolled back
        Schema::create('data', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');
            $table->json('form_data');
            $table->boolean('is_submitted')->default(false);
            $table->text('comments')->nullable();
            $table->string('status')->default('Pending');
            $table->string('form_type')->nullable();
            $table->string('user_type')->nullable();
            $table->string('website_type')->nullable();
            $table->text('user_message')->nullable();
            $table->timestamps();
        });
    }
};
