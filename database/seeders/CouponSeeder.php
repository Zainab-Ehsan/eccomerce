<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        Coupon::updateOrCreate(['code' => 'WELCOME10'], [
            'type' => 'percent', 'value' => 10, 'min_subtotal' => 0, 'is_active' => true,
        ]);

        Coupon::updateOrCreate(['code' => 'SAVE500'], [
            'type' => 'fixed', 'value' => 500, 'min_subtotal' => 3000, 'is_active' => true,
        ]);
    }
}
