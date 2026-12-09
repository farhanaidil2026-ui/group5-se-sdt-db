<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('communication_items')) {
            Schema::create('communication_items', function (Blueprint $table) {
                $table->id('itemID');
                $table->string('iconName');
                $table->string('category');
                $table->string('labelText');
                $table->boolean('is_negative_emotion')->default(false);
                $table->timestamps();
            });

            DB::table('communication_items')->insert([
                // I want
                ['iconName' => '⚽', 'category' => 'I want', 'labelText' => 'I want to play', 'is_negative_emotion' => false, 'created_at' => now(), 'updated_at' => now()],
                ['iconName' => '🖍️', 'category' => 'I want', 'labelText' => 'I want to draw', 'is_negative_emotion' => false, 'created_at' => now(), 'updated_at' => now()],
                ['iconName' => '📚', 'category' => 'I want', 'labelText' => 'I want to read', 'is_negative_emotion' => false, 'created_at' => now(), 'updated_at' => now()],
                ['iconName' => '😴', 'category' => 'I want', 'labelText' => 'I want to sleep', 'is_negative_emotion' => false, 'created_at' => now(), 'updated_at' => now()],
                ['iconName' => '🚶', 'category' => 'I want', 'labelText' => 'I want to walk', 'is_negative_emotion' => false, 'created_at' => now(), 'updated_at' => now()],
                ['iconName' => '💃', 'category' => 'I want', 'labelText' => 'I want to dance', 'is_negative_emotion' => false, 'created_at' => now(), 'updated_at' => now()],
                // I feel
                ['iconName' => '😊', 'category' => 'I feel', 'labelText' => 'I feel happy', 'is_negative_emotion' => false, 'created_at' => now(), 'updated_at' => now()],
                ['iconName' => '😢', 'category' => 'I feel', 'labelText' => 'I feel sad', 'is_negative_emotion' => true, 'created_at' => now(), 'updated_at' => now()],
                ['iconName' => '😠', 'category' => 'I feel', 'labelText' => 'I feel angry', 'is_negative_emotion' => true, 'created_at' => now(), 'updated_at' => now()],
                ['iconName' => '😨', 'category' => 'I feel', 'labelText' => 'I feel scared', 'is_negative_emotion' => true, 'created_at' => now(), 'updated_at' => now()],
                ['iconName' => '😪', 'category' => 'I feel', 'labelText' => 'I feel tired', 'is_negative_emotion' => false, 'created_at' => now(), 'updated_at' => now()],
                ['iconName' => '🤩', 'category' => 'I feel', 'labelText' => 'I feel excited', 'is_negative_emotion' => false, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('communication_items');
    }
};
