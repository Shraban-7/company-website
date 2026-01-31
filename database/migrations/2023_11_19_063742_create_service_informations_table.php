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
        Schema::create('service_informations', function (Blueprint $table) {
            $table->id();
            $table->string('head_title')->default('Service we offer');
            $table->string('main_title')->default('Share Your Demand To
            Design Any Customized Software')->nullable();
            $table->string('main_description')->nullable();
            $table->string('industry_title')->default('Industry we serve');
            $table->string('industry_description')->nullable();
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
        Schema::dropIfExists('service_informations');
    }
};
