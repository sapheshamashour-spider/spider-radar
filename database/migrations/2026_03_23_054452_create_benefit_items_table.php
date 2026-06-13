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
        Schema::create('benefit_items', function (Blueprint $table) {
            $table->id();

            $table->string('title_en')->nullable();
            $table->string('title_ar')->nullable();
            $table->string('title_zh')->nullable();

            $table->string('rate')->nullable();

            $table->string('rate_text_en')->nullable();
            $table->string('rate_text_ar')->nullable();
            $table->string('rate_text_zh')->nullable();

            $table->string('image')->nullable();

            $table->integer('sort')->default(0);
            $table->boolean('is_active')->default(0);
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
        Schema::dropIfExists('benefit_items');
    }
};
