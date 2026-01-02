<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('client_service', function (Blueprint $table) {
            // Just ADD unique index (do not drop anything)
            $table->unique(['client_id', 'service_id']);
        });
    }

    public function down()
    {
        Schema::table('client_service', function (Blueprint $table) {
            // Remove unique index
            $table->dropUnique(['client_id', 'service_id']);
        });
    }
};
