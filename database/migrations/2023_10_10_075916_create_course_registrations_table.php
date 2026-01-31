<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('course_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('father_name');
            $table->string('mother_name');
            $table->string('dob');
            $table->string('email');
            $table->string('phone');
            $table->string('gender');
            $table->boolean('phy_handi');
            $table->string('identification_type');
            $table->string('identification_no');
            $table->string('home_district');
            $table->string('upazila');
            $table->text('address');
            $table->string('post_office');
            $table->string('education');
            $table->boolean('have_computer');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('course_registrations');
    }
};
