<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nodes', function (Blueprint $table) {
            $table->string('metrics_url')->nullable()->after('base_url');
            $table->integer('current_connections')->default(0);
            $table->bigInteger('total_messages_published')->default(0);
            $table->json('raw_metrics')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('nodes', function (Blueprint $table) {
            $table->dropColumn(['metrics_url', 'current_connections', 'total_messages_published', 'raw_metrics']);
        });
    }
};
