<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('formations')) {
            Schema::create('formations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->string('title');
                $table->string('institution');
                $table->date('startDate');
                $table->date('endDate');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('formations');
    }
};