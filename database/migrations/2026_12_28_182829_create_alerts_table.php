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
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alert_channel_id')->constrained('alert_channels')->cascadeOnDelete();
            $table->foreignId('monitor_id')->nullable()->constrained('monitors')->cascadeOnDelete();
            $table->foreignId('incident_id')->nullable()->constrained('incidents')->cascadeOnDelete();
            $table->enum('type', ['down', 'recovery', 'ssl', 'test']);
            $table->enum('status', ['sent', 'failed']);
            $table->string('message')->nullable();
            $table->dateTime('sent_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
