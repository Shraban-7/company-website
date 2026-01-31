<?php

use App\Models\User;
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
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->foreignIdFor(User::class);
            $table->string('title');
            $table->string('slug');
            $table->mediumText('short_description');
            $table->text('body');
            $table->string('banner')->nullable();
            $table->boolean('show_top')->default(false);
            $table->boolean('show_home')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('views')->default(true);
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
        Schema::dropIfExists('blogs');
    }
};
