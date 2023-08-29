<?php

namespace Database\Seeders;

use App\Models\HeadMessage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HeadMessageSeeder extends Seeder
{
    public function run()
    {
        $headMessages = [
            [
                'full_name' => 'John Doe',
                'full_name_am' => 'Ջոն Դո',
                'full_name_or' => 'ଜନ ଡୋ',
                'message' => 'Hello, this is the English message.',
                'message_am' => 'Hello, this is the English message',
                'message_or' => 'Hello, this is the English message',
                'intro' => 'Welcome to our website!',
                'intro_am' => 'Hello, this is the English message',
                'intro_or' => 'Hello, this is the English message',
            ],
            // Add more data as needed
        ];

        foreach ($headMessages as $data) {
            HeadMessage::create($data);
        }
    }
}
