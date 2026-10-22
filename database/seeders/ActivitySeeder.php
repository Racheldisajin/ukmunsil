<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $prices = [25000, 35000, 50000, 75000];

        Activity::all()->each(function (Activity $activity, int $index) use ($prices) {
            if ($index % 2 === 1) {
                $activity->update([
                    'is_paid' => true,
                    'ticket_price' => $prices[$index % count($prices)],
                    'ticket_url' => null,
                ]);
            } else {
                $activity->update([
                    'is_paid' => false,
                    'ticket_price' => 0,
                    'ticket_url' => null,
                ]);
            }
        });
    }
}
