<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('radcheck', function (Blueprint $table) {
            $table->id();
            $table->string('username')->default('');
            $table->string('attribute')->default('');
            $table->string('op', 2)->default('==');
            $table->string('value')->default('');
            $table->index('username');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('radcheck');
    }
};
