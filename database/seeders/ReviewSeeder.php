<?php

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reviews = [
            [
                'author_name' => 'Aswathy Babu',
                'rating' => 5,
                'badge' => 'Study Abroad Counselling',
                'location_tag' => 'Aluva Candidate • Verified Feedback',
                'review_date' => '3 weeks ago',
                'google_review_url' => 'https://maps.google.com/?q=All+Land+Consultancy+Aluva',
                'review_text' => 'I had a great experience with All Land Consultancy. The staff were very professional and helpful throughout the process. Highly recommended for overseas education.',
                'is_active' => true,
                'display_order' => 1,
            ],
            [
                'author_name' => 'JITHIN P',
                'rating' => 5,
                'badge' => 'UK Student Visa',
                'location_tag' => 'UK Master\'s Aspirant • Verified',
                'review_date' => '1 month ago',
                'google_review_url' => 'https://maps.google.com/?q=All+Land+Consultancy+Aluva',
                'review_text' => 'Best consultancy in Aluva. They provided excellent guidance for my UK student visa. The process was smooth and they were always available to clear my doubts.',
                'is_active' => true,
                'display_order' => 2,
            ],
            [
                'author_name' => 'Shamin',
                'rating' => 5,
                'badge' => 'Germany Placement',
                'location_tag' => 'Germany Pathway • Verified Review',
                'review_date' => '1 month ago',
                'google_review_url' => 'https://maps.google.com/?q=All+Land+Consultancy+Aluva',
                'review_text' => 'Highly recommended for Germany placement. They have deep knowledge about the process and helped me at every stage of my application journey.',
                'is_active' => true,
                'display_order' => 3,
            ],
            [
                'author_name' => 'Anandu',
                'rating' => 5,
                'badge' => 'Documentation & Visa',
                'location_tag' => 'Visa Processing • Verified Review',
                'review_date' => '2 months ago',
                'google_review_url' => 'https://maps.google.com/?q=All+Land+Consultancy+Aluva',
                'review_text' => 'Professional and reliable service. They handled my documentation with great care and ensured everything was submitted on time.',
                'is_active' => true,
                'display_order' => 4,
            ],
            [
                'author_name' => 'Riya',
                'rating' => 5,
                'badge' => 'Visa Dossier Filing',
                'location_tag' => 'Study Abroad • Verified Review',
                'review_date' => '2 months ago',
                'google_review_url' => 'https://maps.google.com/?q=All+Land+Consultancy+Aluva',
                'review_text' => 'Great support for visa documentation. Thank you team All Land for making my dream of studying abroad a reality!',
                'is_active' => true,
                'display_order' => 5,
            ],
            [
                'author_name' => 'Sinto Varghese',
                'rating' => 5,
                'badge' => 'Overseas Career Guidance',
                'location_tag' => 'Career Planning • Verified Review',
                'review_date' => '2 months ago',
                'google_review_url' => 'https://maps.google.com/?q=All+Land+Consultancy+Aluva',
                'review_text' => 'Good service. I am happy with the guidance I received for my overseas career planning. Highly recommended.',
                'is_active' => true,
                'display_order' => 6,
            ],
            [
                'author_name' => 'Jeena George',
                'rating' => 5,
                'badge' => 'University Shortlisting',
                'location_tag' => 'Higher Studies • Verified Review',
                'review_date' => '3 months ago',
                'google_review_url' => 'https://maps.google.com/?q=All+Land+Consultancy+Aluva',
                'review_text' => 'I had an excellent experience with All Land Consultancy. The team was incredibly supportive and knowledgeable, guiding me through every step.',
                'is_active' => true,
                'display_order' => 7,
            ],
            [
                'author_name' => 'Megha Sunny',
                'rating' => 5,
                'badge' => 'Germany Student Visa',
                'location_tag' => 'Germany Aspirant • Verified Review',
                'review_date' => '3 months ago',
                'google_review_url' => 'https://maps.google.com/?q=All+Land+Consultancy+Aluva',
                'review_text' => 'One of the best agencies for abroad education in Aluva. Transparent dealings and friendly approach from all counsellors.',
                'is_active' => true,
                'display_order' => 8,
            ],
            [
                'author_name' => 'Akhil Raj',
                'rating' => 5,
                'badge' => 'Germany Public University',
                'location_tag' => 'Germany Tech Candidate • Verified',
                'review_date' => '3 months ago',
                'google_review_url' => 'https://maps.google.com/?q=All+Land+Consultancy+Aluva',
                'review_text' => 'Best educational consultants for Germany in Kerala! They guided me step-by-step with APS certification, blocked account setup, and public university admissions with zero tuition fee.',
                'is_active' => true,
                'display_order' => 9,
            ],
            [
                'author_name' => 'Sandra Mathew',
                'rating' => 5,
                'badge' => 'Israel Caregiver Placement',
                'location_tag' => 'Israel Caregiver • Verified',
                'review_date' => '4 months ago',
                'google_review_url' => 'https://maps.google.com/?q=All+Land+Consultancy+Aluva',
                'review_text' => 'Very supportive counsellors who guided my caregiver documentation for Israel. Everything from legal document vetting to medical verification and visa clearance was handled smoothly.',
                'is_active' => true,
                'display_order' => 10,
            ],
        ];

        foreach ($reviews as $rev) {
            Review::updateOrCreate(
                ['author_name' => $rev['author_name']],
                $rev
            );
        }
    }
}
