<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
  use App\Models\Service;
class AdminUserSeeder extends Seeder
{
 

public function run()
{
    Service::firstOrCreate(
        ['name' => 'free'],
        [
            'cards_limit' => 100,
            'is_default'  => true,
            'is_active'   => true,
        ]
    );
}

}
