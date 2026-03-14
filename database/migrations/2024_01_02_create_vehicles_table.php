<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('brand');
            $table->string('model');
            $table->year('year');
            $table->decimal('price', 10, 2);
            $table->integer('mileage')->nullable();
            $table->string('fuel_type')->nullable(); // petrol, diesel, electric
            $table->string('condition')->nullable(); // new, used
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('vehicles');
    }
};
