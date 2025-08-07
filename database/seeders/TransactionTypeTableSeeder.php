<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionTypeTableSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        DB::table('transaction_types')->insert([
            [
                'name' => 'Cash In',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Cash Out',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}