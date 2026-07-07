<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('radacct', function (Blueprint $table) {
            $table->id('radacctid');
            $table->string('acctsessionid')->default('');
            $table->string('acctuniqueid')->default('');
            $table->string('username')->default('');
            $table->string('nasipaddress');
            $table->string('nasportid')->nullable();
            $table->dateTime('acctstarttime')->nullable();
            $table->dateTime('acctupdatetime')->nullable();
            $table->dateTime('acctstoptime')->nullable();
            $table->unsignedBigInteger('acctsessiontime')->nullable();
            $table->unsignedBigInteger('acctinputoctets')->default(0);
            $table->unsignedBigInteger('acctoutputoctets')->default(0);
            $table->string('calledstationid')->nullable();
            $table->string('callingstationid')->nullable();
            $table->string('acctterminatecause')->nullable();
            $table->string('framedipaddress')->nullable();
            $table->index('username');
            $table->index('acctuniqueid');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('radacct');
    }
};
