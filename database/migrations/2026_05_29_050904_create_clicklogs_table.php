<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clicklogs', function (Blueprint $table) {
            $table->id();
            $table->foreignID(column: 'user_id')->constrained(table: 'campaigns')->onDelete('cascade');
            $table->foreignID(column: 'campaign_id')->constrained(table: 'campaigns')->onDelete('cascade');
            $table->string(column: 'ip_address');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clicklogs');
    }
};
