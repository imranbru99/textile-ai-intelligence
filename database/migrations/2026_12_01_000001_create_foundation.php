<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('factory_id')->nullable()->constrained();
            $table->string('locale', 2)->default('en');
            $table->string('units')->default('metric');
            $table->string('demo_role')->nullable()->unique();
        });
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->boolean('enabled');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['demo_role']);
            $table->dropConstrainedForeignId('factory_id');
            $table->dropColumn(['locale', 'units', 'demo_role']);
        });
        Schema::dropIfExists('factories');
    }
};
