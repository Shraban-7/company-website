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
        Schema::create('project_requests', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('company_name');
            $table->mediumText('address');
            $table->string('budget_range');
            $table->string('time_period')->nullable();
            $table->string('project_type');
            $table->string('country')->nullable();
            $table->string('pages')->nullable();
            $table->mediumText('similar_sites')->nullable();
            $table->boolean('has_hosting');
            $table->boolean('has_domain');
            $table->boolean('has_content');
            $table->boolean('has_logo');
            $table->text('details')->nullable();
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
        Schema::dropIfExists('project_requests');
    }
};
