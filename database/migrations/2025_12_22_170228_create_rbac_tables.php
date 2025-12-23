<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('role_user', function (Blueprint $table) {
            $table->uuid('user_id');
            $table->foreignId('role_id');

            $table->primary(['user_id', 'role_id']);
        });

        Schema::create('resource_role', function (Blueprint $table) {
            $table->foreignId('role_id');
            $table->foreignId('resource_id');

            $table->primary(['role_id', 'resource_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resource_role');
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('resources');
        Schema::dropIfExists('roles');
    }
};
