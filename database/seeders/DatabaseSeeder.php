<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Service;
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
        $accounts = [
            [
                'name' => 'Admin User',
                'email' => 'ratnathuon@gmail.com',
                'role' => UserRole::Admin,
            ],
            [
                'name' => 'Owner User',
                'email' => 'owner@example.com',
                'role' => UserRole::Owner,
            ],
            [
                'name' => 'Standard User',
                'email' => 'moysivelang@gmail.com',
                'role' => UserRole::User,
            ],
        ];

        $seededUsers = [];
        foreach ($accounts as $account) {
            $seededUsers[$account['email']] = User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'password' => 'password',
                    'email_verified_at' => now(),
                ],
            );
        }

        $owner = $seededUsers['owner@example.com'];

        $roomTypes = [
            [
                'name' => 'Junior Suite',
                'thumbnail' => 'theme/img/room-1.jpg',
                'price' => 100,
                'star' => 5,
                'accessories' => ['Bed' => '3 Bed', 'Bath' => '2 Bath', 'Wifi' => 'Free'],
                'description' => 'Cozy luxury suite with modern amenities and city view.',
                'rooms' => [
                    ['title' => 'Room 101', 'floor' => '1st Floor'],
                    ['title' => 'Room 102', 'floor' => '1st Floor'],
                ],
            ],
            [
                'name' => 'Executive Suite',
                'thumbnail' => 'theme/img/room-2.jpg',
                'price' => 150,
                'star' => 5,
                'accessories' => ['Bed' => '2 King', 'Bath' => '2 Bath', 'Wifi' => 'Free'],
                'description' => 'Spacious executive suite tailored for business and leisure.',
                'rooms' => [
                    ['title' => 'Room 201', 'floor' => '2nd Floor'],
                ],
            ],
            [
                'name' => 'Super Deluxe',
                'thumbnail' => 'theme/img/room-3.jpg',
                'price' => 220,
                'star' => 5,
                'accessories' => ['Bed' => '2 King', 'Bath' => '3 Bath', 'Wifi' => 'Fiber'],
                'description' => 'Top-tier penthouse deluxe suite with panoramic balcony.',
                'rooms' => [
                    ['title' => 'Room 301', 'floor' => '3rd Floor'],
                ],
            ],
        ];

        foreach ($roomTypes as $typeData) {
            $rooms = $typeData['rooms'];
            unset($typeData['rooms']);

            $roomType = RoomType::updateOrCreate(
                ['name' => $typeData['name']],
                array_merge($typeData, ['user_id' => $owner->id]),
            );

            foreach ($rooms as $roomData) {
                Room::firstOrCreate(
                    ['room_type_id' => $roomType->id, 'title' => $roomData['title']],
                    ['floor' => $roomData['floor']],
                );
            }
        }

        $services = [
            ['icon' => 'fa fa-hotel fa-2x text-primary', 'title' => 'Rooms & Appartment', 'description' => 'Luxury rooms and suites for every stay.'],
            ['icon' => 'fa fa-utensils fa-2x text-primary', 'title' => 'Food & Restaurant', 'description' => 'Fine dining and 24/7 room service.'],
            ['icon' => 'fa fa-spa fa-2x text-primary', 'title' => 'Spa & Fitness', 'description' => 'Relaxing spa treatments and wellness lounge.'],
        ];

        foreach ($services as $serviceData) {
            Service::firstOrCreate(
                ['title' => $serviceData['title']],
                $serviceData,
            );
        }
    }
}
