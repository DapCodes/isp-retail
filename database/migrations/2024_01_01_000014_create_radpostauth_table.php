<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('radpostauth', function (Blueprint $table) {
            $table->id();
            $table->string('username');
            $table->string('pass')->default('');
            $table->string('reply');
            $table->timestamp('authdate')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('radpostauth');
    }
};
