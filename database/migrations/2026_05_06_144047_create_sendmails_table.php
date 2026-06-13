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
        Schema::create('sendmails', function (Blueprint $table) {
            $table->id();
            $table->string('value_trial')->nullable();
            $table->longText('reject')->nullable();
            $table->longText('approve')->nullable();

            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('sendmails');
    }
};
