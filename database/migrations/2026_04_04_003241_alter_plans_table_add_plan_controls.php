<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            if (!Schema::hasColumn('plans', 'enable_trial')) {
                $table->boolean('enable_trial')->default(1)->after('plan_category_id');
            }

            if (!Schema::hasColumn('plans', 'enable_subscribe')) {
                $table->boolean('enable_subscribe')->default(1)->after('enable_trial');
            }

            if (!Schema::hasColumn('plans', 'price_before_discount')) {
                $table->decimal('price_before_discount', 10, 2)->default(0)->after('title_zh');
            }

            if (!Schema::hasColumn('plans', 'discount_percentage')) {
                $table->unsignedInteger('discount_percentage')->default(0)->after('price_before_discount');
            }

            if (!Schema::hasColumn('plans', 'subscription_days')) {
                $table->unsignedInteger('subscription_days')->default(30)->after('discount_percentage');
            }

            if (!Schema::hasColumn('plans', 'trial_days')) {
                $table->unsignedInteger('trial_days')->default(0)->after('subscription_days');
            }
        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $columns = [
                'enable_trial',
                'enable_subscribe',
                'price_before_discount',
                'discount_percentage',
                'subscription_days',
                'trial_days',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('plans', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
