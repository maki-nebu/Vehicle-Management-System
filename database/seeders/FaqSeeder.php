<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run()
    {
        $faqs = [
            [
                'question' => 'What is the Addis Ababa City Innovation and Technology Development Bureau (ITDB)?',
                'answer' => 'The ITDB is a government organization established in April 2009 GC with a mission to develop and implement information technology solutions to enhance service delivery, research, and technological innovation in Addis Ababa.',
            ],
            [
                'question' => 'How did the ITDB evolve over the years?',
                'answer' => 'The ITDB started as an agency and later gained bureau status through restructuring in September 2019 GC, focusing on leveraging technology to transform the city and streamline service delivery.',
            ],
            [
                'question' => 'What is the purpose of the recent reorganization of the ITDB?',
                'answer' => 'The recent reorganization aims to enhance service delivery, address resident concerns, and make the city smarter through technology-enabled solutions, as outlined in Proclamation No. 74/2015.',
            ],
            [
                'question' => 'What are the primary tasks of the ITDB?',
                'answer' => 'The ITDB is responsible for conducting research to improve existing technology, developing new technology, establishing information systems, and ensuring the quality and reliability of IT infrastructure in the city.',
            ],
            [
                'question' => 'How does the ITDB contribute to Addis Ababa\'s growth?',
                'answer' => 'The ITDB supports the city administration by implementing ICT solutions, conducting policy analysis, and promoting strategic thinking to drive economic growth and improve citizens\' lives.',
            ],
            [
                'question' => 'What is the vision of the ITDB for the future?',
                'answer' => 'The vision is to implement major IT technologies by 2025, creating a sustainable and resilient city that offers convenience and benefits to residents and visitors alike.',
            ],
            [
                'question' => 'What values does the ITDB uphold?',
                'answer' => 'The ITDB values include availability, affordability, accessibility, sustainability, resilience, advocating technologies, economic thriving, environmental friendliness, health and safety, and quality of life improvement.',
            ],
            [
                'question' => 'How does the ITDB contribute to service optimization?',
                'answer' => 'The ITDB monitors and supports developed IT infrastructures, optimizes existing systems, and ensures standards compliance to address political, social, and economic challenges.',
            ],
            [
                'question' => 'What role does research play in the ITDB\'s activities?',
                'answer' => 'Research is essential for improving existing technology, developing new solutions, and enhancing information technology infrastructures that benefit residents and visitors.',
            ],
            [
                'question' => 'How does the ITDB align with the city\'s goals?',
                'answer' => 'The ITDB aligns with the city\'s objectives by leveraging technology to accelerate economic growth, deliver better public services, and create positive changes in the lives of citizens.',
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq);
        }
    }
}
