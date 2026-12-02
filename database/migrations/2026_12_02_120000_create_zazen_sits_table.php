<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zazen_sits', function (Blueprint $table) {
            $table->id();
            $table->string('sit_label');
            $table->date('sat_on')->nullable();
            $table->unsignedInteger('minutes')->default(0);
            $table->string('hall_name');
            $table->boolean('stayed')->default(false);
            $table->string('posture');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zazen_sits');
    }
};
