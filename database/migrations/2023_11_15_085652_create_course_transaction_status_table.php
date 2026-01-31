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
        Schema::create('course_transaction_status', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_registration_id');
            $table->string('on_office')->default(0);
            $table->string('to_number')->nullable();
            $table->string('from_number')->nullable();
            $table->string('transaction_method')->nullable();
            $table->string('transaction_code')->nullable();
            $table->string('transaction_screenshot')->nullable();
            $table->string('status')->default(0);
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
        Schema::dropIfExists('course_transaction_status');
    }
};
