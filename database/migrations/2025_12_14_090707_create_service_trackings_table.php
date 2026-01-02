<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_trackings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('client_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('service_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('month'); // 1–12
            $table->unsignedSmallInteger('year'); // 2024, 2025

            $table->string('status'); 
            // Pending | Docs Requested | Docs Received | Submitted | Filed

            $table->text('remarks')->nullable();

            $table->timestamps();

            // one record per client-service per month
            $table->unique(['client_id', 'service_id', 'month', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_trackings');
    }
};

