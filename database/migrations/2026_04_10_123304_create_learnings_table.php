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
        Schema::create('learnings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_category_id')->constrained()->onDelete('cascade');
            $table->string('title_en');
            $table->string('title_ar');
            $table->string('title_zh');
            $table->text('des_en')->nullable();
            $table->text('des_ar')->nullable();
            $table->text('des_zh')->nullable();
            $table->text('article_en')->nullable();
            $table->text('article_ar')->nullable();
            $table->text('article_zh')->nullable();
            $table->string('video_url')->nullable();
            $table->string('video_time')->default(15);
            $table->integer('lesson');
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
        Schema::dropIfExists('learnings');
    }
};
