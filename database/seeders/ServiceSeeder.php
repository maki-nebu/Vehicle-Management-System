<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();
        $services = [
            [
                'name' => 'Conducting research',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for conducting research.',
            ],
            [
                'name' => 'Implementation of smart technology',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for implementing smart technology.',
            ],
            [
                'name' => 'Improvement and implementation of innovation and technology programs, standards',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for improving and implementing innovation and technology programs and standards.',
            ],
            // Add more services here following the same structure
            [
                'name' => 'Development of a city-wide database',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for developing a city-wide database.',
            ],
            [
                'name' => 'City-wide database management',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for city-wide database management.',
            ],
            [
                'name' => 'Information technology infrastructure feasibility study',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for IT infrastructure feasibility study.',
            ],
            [
                'name' => 'Information technology infrastructure design',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for IT infrastructure design.',
            ],
            [
                'name' => 'Development of information technology infrastructure',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for developing IT infrastructure.',
            ],
            [
                'name' => 'Software system development feasibility study',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for software system development feasibility study.',
            ],
            [
                'name' => 'Software system design',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for software system design.',
            ],
            [
                'name' => 'Developing software systems',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for developing software systems.',
            ],
            [
                'name' => 'Integration of information technology',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for integrating IT.',
            ],
            [
                'name' => 'Controlling the management of information technology infrastructure',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for controlling IT infrastructure management.',
            ],
            [
                'name' => 'Managing the software system',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for managing software systems.',
            ],
            [
                'name' => 'Information Technology Consulting, Professional Licensing',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for IT consulting and professional licensing.',
            ],
            [
                'name' => 'Information technology capacity building',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for IT capacity building.',
            ],
            [
                'name' => 'Information technology infrastructure maintenance, renewal and disposal',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for IT infrastructure maintenance, renewal, and disposal.',
            ],
            [
                'name' => 'Controlling the security of information and publications of the city administration',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for controlling IT security and publications.',
            ],
            [
                'name' => 'Information Technology Audit',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for IT audit.',
            ],
            [
                'name' => 'Cyber Security Audit',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for cyber security audit.',
            ],
            [
                'name' => 'Cloud Data Center Service',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for cloud data center.',
            ],
            [
                'name' => 'Information Technology Center of Excellence; Organizing Incubation Center',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for IT center of excellence and organizing incubation center.',
            ],
            [
                'name' => 'Supporting indigenous technologies and information technology transfer',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for supporting indigenous technologies and IT transfer.',
            ],
            [
                'name' => 'Supporting the urban administration curriculum with technology',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for supporting urban administration curriculum with technology.',
            ],
            [
                'name' => 'Implementation of e-government and digitalization',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for implementing e-government and digitalization.',
            ],
            [
                'name' => 'Recognition for innovation and technology development and creative works',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for recognizing innovation and technology development.',
            ],
            [
                'name' => 'Ensuring the quality of information technology infrastructure and systems',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for ensuring IT infrastructure and systems quality.',
            ],
            [
                'name' => 'Geographical Information System Platform Service',
                'icon' => $faker->randomElement([
                    'fa-solid fa-computer',
                    'fa-solid fa-print',
                    'fa-solid fa-book',
                    'fa-solid fa-microchip',
                    'fa-solid fa-database',
                    'fa-solid fa-city',
                ]),
                'directorate_id' => rand(1, 4),
                'status' => rand(1, 0),
                'description' => 'Service description for GIS platform.',
            ],
        ];

        foreach ($services as $serviceData) {
            Service::create($serviceData);
        }
    }
}

