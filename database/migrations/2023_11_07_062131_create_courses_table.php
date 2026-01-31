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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('type_id');
            $table->unsignedBigInteger('venue_id');
            $table->unsignedBigInteger('instructor_id');
            $table->string('title');
            $table->string('prefix')->nullable();
            $table->text('short_description');
            $table->text('long_description');
            $table->string('banner')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('discount_price', 10, 2)->nullable()->default(0);
            $table->text('short_message')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('total_hours');
            $table->date('last_date_of_registration');
            $table->longText('curriculum')->nullable();
            $table->json('schedule')->nullable();
            $table->string('available_seat')->nullable();
            $table->unsignedBigInteger('num_of_classes');
            $table->unsignedBigInteger('total_seat');
            $table->string('batch')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
