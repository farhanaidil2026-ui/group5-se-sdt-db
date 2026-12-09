<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('voice_clips')) {
            Schema::create('voice_clips', function (Blueprint $table) {
                $table->id('clipID');
                $table->unsignedBigInteger('childID');
                $table->unsignedBigInteger('itemID');
                $table->string('audioPath');
                $table->integer('duration')->default(5);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('voice_clips');
    }
};
