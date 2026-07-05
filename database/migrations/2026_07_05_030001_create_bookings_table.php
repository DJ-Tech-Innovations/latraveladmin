<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('contact_method');
            $table->string('package_id')->nullable();
            $table->string('package_label');
            $table->string('departure_city');
            $table->string('trip_type');
            $table->date('departure_date');
            $table->date('return_date')->nullable();
            $table->unsignedInteger('adults');
            $table->unsignedInteger('children');
            $table->unsignedInteger('infants');
            $table->string('budget');
            $table->string('hotel');
            $table->text('notes')->nullable();
            $table->string('status')->default('new');
            $table->timestamps();

            $table->foreign('package_id')->references('id')->on('packages')->nullOnDelete();
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
