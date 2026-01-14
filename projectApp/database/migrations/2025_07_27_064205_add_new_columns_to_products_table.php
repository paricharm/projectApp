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
        Schema::table('products', function (Blueprint $table) {
            $table->string('title',350)->nullable();
            $table->string('downloads',120)->nullable();
            $table->string('size',120)->nullable();
            $table->string('rating',120)->nullable();
            $table->string('created',120)->nullable();
            $table->string('version',120)->nullable();
            $table->string('license',120)->nullable();
            $table->string('release',120)->nullable();
            $table->string('language',120)->nullable();
            $table->string('requirement',120)->nullable();
            $table->string('description',120)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }
};
