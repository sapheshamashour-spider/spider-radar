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
        Schema::create('term_sections', function (Blueprint $table) {
            $table->id();
            $table->string('key'); // acceptance, service_description ...

            $table->string('title_en')->nullable();
            $table->string('title_ar')->nullable();
            $table->string('title_zh')->nullable();

            $table->longText('content_en')->nullable();
            $table->longText('content_ar')->nullable();
            $table->longText('content_zh')->nullable();

            $table->integer('order')->default(0);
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
        Schema::dropIfExists('term_sections');
    }
};
