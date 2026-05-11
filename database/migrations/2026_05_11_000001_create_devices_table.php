<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('type', 40);
            $table->string('brand', 80)->nullable();
            $table->string('model', 100)->nullable();
            $table->string('serial_number', 120)->unique();
            $table->string('asset_tag', 80)->unique();
            $table->string('status', 30)->default('available');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
