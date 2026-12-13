<?php

namespace Database\Seeders;

use App\Enums\UrgencyLevel;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Kidnapping threat or incident', 'suggested_urgency' => UrgencyLevel::CRITICAL->value],
            ['name' => 'Armed attack', 'suggested_urgency' => UrgencyLevel::CRITICAL->value],
            ['name' => 'Robbery and violent crime', 'suggested_urgency' => UrgencyLevel::HIGH->value],
            ['name' => 'Communal or interpersonal conflict', 'suggested_urgency' => UrgencyLevel::HIGH->value],
            ['name' => 'Threat to persons or property', 'suggested_urgency' => UrgencyLevel::MEDIUM->value],
            ['name' => 'Suspicious movement or activity', 'suggested_urgency' => UrgencyLevel::MEDIUM->value],
            ['name' => 'Other security concern', 'suggested_urgency' => UrgencyLevel::LOW->value],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}