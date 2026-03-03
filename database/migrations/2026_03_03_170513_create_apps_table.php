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
        Schema::create('apps', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->string('key');
            $table->string('secret');
            $table->boolean('enabled')->default(true);
            $table->boolean('enable_client_messages')->default(false);
            $table->boolean('enable_user_authentication')->default(false);
            
            // Limits (Nullable integers per Soketi best practices for SQL Driver)
            $table->integer('max_connections')->nullable()->default(null);
            $table->integer('max_backend_events_per_sec')->nullable()->default(null);
            $table->integer('max_client_events_per_sec')->nullable()->default(null);
            $table->integer('max_read_req_per_sec')->nullable()->default(null);
            $table->integer('max_presence_members_per_channel')->nullable()->default(null);
            $table->integer('max_presence_member_size_in_kb')->nullable()->default(null);
            $table->integer('max_channel_name_length')->nullable()->default(null);
            $table->integer('max_event_channels_at_once')->nullable()->default(null);
            $table->integer('max_event_name_length')->nullable()->default(null);
            $table->integer('max_event_payload_in_kb')->nullable()->default(null);
            $table->integer('max_event_batch_size')->nullable()->default(null);
            
            $table->json('webhooks')->nullable();
            
            // Metadata for the panel
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apps');
    }
};
