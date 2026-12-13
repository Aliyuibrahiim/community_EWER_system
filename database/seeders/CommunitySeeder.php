<?php

namespace Database\Seeders;

use App\Models\Community;
use Illuminate\Database\Seeder;

class CommunitySeeder extends Seeder
{
    public function run(): void
    {
        $communities = [
            ['name' => 'Sabon Tasha', 'lga' => 'Chikun', 'state' => 'Kaduna'],
            ['name' => 'Barnawa', 'lga' => 'Kaduna South', 'state' => 'Kaduna'],
            ['name' => 'Ungwan Rimi', 'lga' => 'Kaduna North', 'state' => 'Kaduna'],
            ['name' => 'Rigasa', 'lga' => 'Igabi', 'state' => 'Kaduna'],
            ['name' => 'Narayi', 'lga' => 'Chikun', 'state' => 'Kaduna'],
        ];

        foreach ($communities as $community) {
            Community::firstOrCreate($community, ['is_active' => true]);
        }
    }
}