<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCoursesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    public function up()
{
    Schema::create('courses', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('slug')->unique();
        $table->text('description');
        $table->longText('full_description')->nullable();
        $table->string('price');
        $table->string('original_price')->nullable();
        $table->float('rating')->default(0);
        $table->string('duration')->nullable();
        $table->string('level')->nullable();
        $table->string('platform')->nullable();
        $table->string('instructor')->nullable();
        $table->text('instructor_bio')->nullable();
        $table->string('image')->nullable();
        $table->json('what_you_will_learn')->nullable();
        $table->json('features')->nullable();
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
        Schema::dropIfExists('courses');
    }
}
