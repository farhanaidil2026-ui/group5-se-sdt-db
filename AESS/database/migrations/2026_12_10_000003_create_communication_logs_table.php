<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('communication_logs')) {
            Schema::create('communication_logs', function (Blueprint $table) {
                $table->id('logID');
                $table->unsignedBigInteger('childID');
                $table->unsignedBigInteger('itemID');
                $table->timestamp('timestamp')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('communication_logs');
    }
};
