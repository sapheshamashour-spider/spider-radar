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
  public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->date('trial_start')->nullable()->after('status');
            $table->date('trial_end')->nullable()->after('trial_start');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['trial_start', 'trial_end']);
        });
    }
};
