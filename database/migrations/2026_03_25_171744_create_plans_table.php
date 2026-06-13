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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_category_id')->constrained()->onDelete('cascade');

            $table->string('title_en')->nullable();
            $table->string('title_ar')->nullable();
            $table->string('title_zh')->nullable();

            $table->decimal('current_price', 10, 2)->nullable();
            $table->decimal('old_price', 10, 2)->nullable();
            $table->decimal('first_month_price', 10, 2)->nullable();

            $table->string('discount_badge_one_en')->nullable();
            $table->string('discount_badge_one_ar')->nullable();
            $table->string('discount_badge_one_zh')->nullable();

            $table->string('discount_badge_two_en')->nullable();
            $table->string('discount_badge_two_ar')->nullable();
            $table->string('discount_badge_two_zh')->nullable();

            $table->text('features_en')->nullable();
            $table->text('features_ar')->nullable();
            $table->text('features_zh')->nullable();

            $table->string('button_text_en')->nullable();
            $table->string('button_text_ar')->nullable();
            $table->string('button_text_zh')->nullable();

            $table->string('button_two_text_en')->nullable();
            $table->string('button_two_text_ar')->nullable();
            $table->string('button_two_text_zh')->nullable();

            $table->string('theme_color')->nullable(); // premium / plus / custom
            $table->integer('sort')->default(0);
            $table->boolean('status')->default(1);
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
        Schema::dropIfExists('plans');
    }
};
