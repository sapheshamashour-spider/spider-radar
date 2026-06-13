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
        Schema::create('about_sections', function (Blueprint $table) {
            $table->id();
                // Title
                $table->string('title_en')->nullable();
                $table->string('title_ar')->nullable();
                $table->string('title_zh')->nullable();

                // Description
                $table->text('description_en')->nullable();
                $table->text('description_ar')->nullable();
                $table->text('description_zh')->nullable();

                // Button
                $table->string('button_text_en')->nullable();
                $table->string('button_text_ar')->nullable();
                $table->string('button_text_zh')->nullable();
                $table->string('button_url')->nullable();

                // Top Card
                $table->string('top_title_en')->nullable();
                $table->string('top_title_ar')->nullable();
                $table->string('top_title_zh')->nullable();
                $table->string('top_number')->nullable();

                // Bottom Card
                $table->string('bottom_title_en')->nullable();
                $table->string('bottom_title_ar')->nullable();
                $table->string('bottom_title_zh')->nullable();
                $table->string('bottom_number')->nullable();

                // Image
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
        Schema::dropIfExists('about_sections');
    }
};
