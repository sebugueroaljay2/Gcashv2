<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ChargeTableSeeder extends Seeder
{
    public function run()
    {
        $data = [];
        $min = 1;
        $max_limit = 10000;
        $step = 250;
        $charge = 5;

        $now = Carbon::now();

        while ($min <= $max_limit) {
            $max = $min + $step - 1;

            $data[] = [
                'amount' => "{$min}-{$max}",
                'charges' => $charge,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $min += $step;
            $charge += 5;
        }

        DB::table('charge_types')->insert($data);
    }
}