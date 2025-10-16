<?php
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataSeeder extends Seeder
{
    public function run()
    {
        DB::table('data')->insert([
            [
                'id' => 1,
                'session_id' => 'f1rz23nwe',
                'form_data' => json_encode(['phone' => '7410857458']),
                'is_submitted' => 0,
                'comments' => NULL,
                'status' => 'Pending',
                'created_at' => '2025-02-10 07:28:22',
                'updated_at' => NULL,
                'form_type' => NULL,
                'user_type' => NULL,
                'website_type' => NULL,
                'user_message' => NULL,
            ],
            // Add more rows here...
        ]);
    }
}
