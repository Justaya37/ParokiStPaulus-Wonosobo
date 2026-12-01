<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('db_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('table_name', 100)->index();
            $table->unsignedBigInteger('record_id')->index();
            $table->string('action', 20)->index(); // INSERT, UPDATE, DELETE
            $table->longText('old_data')->nullable(); // JSON formatted data before change
            $table->longText('new_data')->nullable(); // JSON formatted data after change
            $table->string('db_user', 100); // stores CURRENT_USER()
            $table->timestamp('changed_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('db_audit_logs');
    }
};
