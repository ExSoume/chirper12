<?php



namespace Database\Seeders;



use App\Models\User;

use App\Models\Chirp;

use Illuminate\Database\Seeder;



class ChirpSeeder extends Seeder

{

    public function run(): void

    {

        // Create a few sample users if they don't exist

        $users = User::count() < 3

                    ? collect([

                        User::create([

                            'name' => 'Malcolm Todd',

                            'email' => 'malcolmtodd@sweetboy.com',

                            'password' => bcrypt('password'),

                        ]),

                        User::create([

                            'name' => 'Oliver Sykes',

                            'email' => 'olobersykes@bmth.com',

                            'password' => bcrypt('password'),

                        ]),

                        User::create([

                            'name' => 'Chester Bennington',

                            'email' => 'chester@linkinpark.com',

                            'password' => bcrypt('password'),

                        ]),

                    ])

                    : User::take(3)->get();



        // Sample chirps

        $chirps = [

            'Vanisher horizon, SCRAPER AOTY 2025',

            'Escutem sweet boy',

            'Alan Wake 2 apenas',

            'Eu odeio IPSSI',

            'Eu odeio QTS',

            'Eu odeio ética',

        ];



        // Create chirps for random users

        foreach ($chirps as $message) {

            $users->random()->chirps()->create([

                'message' => $message,

                'created_at' => now()->subMinutes(rand(5, 1440)),

            ]);

        }

    }

}