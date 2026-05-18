<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Kurbick',
            'email' => 'kurbic@gmail.com'
        ]);

        Listing::factory(6)->create([
            'user_id' => $user->id 
        ]);

        // Listing::create([
        //     'title' => 'Laravel Senior Developer',
        //     'tags' => 'laravel, javascript',
        //     'company' => 'Acme Corp',
        //     'location' => 'Boston, MA',
        //     'email' => 'email@email.com',
        //     'website' => 'http://www.acme.com',
        //     'description' => 'Some Description for Laravel Senior Developer'
        // ]);

        // Listing::create([
        //     'title' => 'Full-Stack Engineer',
        //     'tags' => 'laravel, backend, api',
        //     'company' => 'Stark Industries',
        //     'location' => 'New Tork, NY',
        //     'email' => 'email2@email.com',
        //     'website' => 'http://www.starkindustries.com',
        //     'description' => 'Some Description Full-Stack Engineer'
        // ]);
    }
}
