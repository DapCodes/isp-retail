<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internet_packages', function (Blueprint $table) {
            $table->id();
            $table->string('package_name');
            $table->unsignedInteger('download_speed');
            $table->unsignedInteger('upload_speed');
            $table->decimal('price', 12, 2);
            $table->string('radius_profile')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internet_packages');
    }
};
