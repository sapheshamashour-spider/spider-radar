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
        Schema::create('hero_sections', function (Blueprint $table) {
            $table->id();

            $table->string('title_en')->nullable();
            $table->string('title_ar')->nullable();
            $table->string('title_zh')->nullable();

            $table->string('highlight_text_en')->nullable();
            $table->string('highlight_text_ar')->nullable();
            $table->string('highlight_text_zh')->nullable();

            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();
            $table->text('description_zh')->nullable();

            $table->string('button_one_text_en')->nullable();
            $table->string('button_one_text_ar')->nullable();
            $table->string('button_one_text_zh')->nullable();

            $table->string('button_two_text_en')->nullable();
            $table->string('button_two_text_ar')->nullable();
            $table->string('button_two_text_zh')->nullable();

            $table->string('follow_text_en')->nullable();
            $table->string('follow_text_ar')->nullable();
            $table->string('follow_text_zh')->nullable();

            $table->string('button_one_url')->nullable();
            $table->string('button_two_url')->nullable();

            $table->string('image')->nullable();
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
        Schema::dropIfExists('hero_sections');
    }
};
