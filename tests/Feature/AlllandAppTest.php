<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Service;
use App\Models\Course;
use App\Models\Event;
use App\Models\Blog;
use App\Models\Destination;
use App\Models\Inquiry;
use App\Models\InstagramReel;
use App\Models\Review;
use App\Mail\InquiryThankYouMail;
use App\Mail\AdminInquiryNotificationMail;
use Illuminate\Support\Facades\Mail;

class AlllandAppTest extends TestCase
{
    protected $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->adminUser = User::where('email', 'admin@alllandconsultancy.com')->first();
    }

    public function test_homepage_loads_successfully_with_data(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('All Land Consultancy');
        $response->assertSee('Germany');
        // Verify official Instagram reels load
        $response->assertSee('Choosing the Right Course is the First Step Towards the Right Future!');
        $response->assertSee('https://www.instagram.com/reel/DgNJX2bR5oy/');
        $response->assertSee('images/reels/reel-1-choosing-course.jpg');
        $response->assertSee('https://www.instagram.com/reel/Df9CngDR0FN/');
        $response->assertSee('https://www.instagram.com/reel/Df3s_r2RfD4/');
        $response->assertSee('https://www.instagram.com/reel/Dfg51NdRihS/');
        $response->assertSee('https://www.instagram.com/reel/De_gMK8RwVM/');
        $response->assertSee('https://www.instagram.com/reel/DdN0ZedRCV_/');
        $response->assertSee('https://www.instagram.com/reel/DdI8AAyxCjv/');
        $response->assertSee('https://www.instagram.com/reel/DdG3QxKR1dH/');
    }

    public function test_about_page_loads(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
        $response->assertSee('About Us');
    }

    public function test_services_index_and_detail(): void
    {
        $response = $this->get('/services');
        $response->assertStatus(200);
        $response->assertSee('Visa Assistance');
        $response->assertSee('Placement Assistance');

        $responseDetail = $this->get('/services/visa-assistance');
        $responseDetail->assertStatus(200);
        $responseDetail->assertSee('Visa Assistance');

        // Test Placement Assistance detail page with Israel Caregiver content
        $responsePlacement = $this->get('/services/placement-assistance');
        $responsePlacement->assertStatus(200);
        $responsePlacement->assertSee('Placement Assistance');
        $responsePlacement->assertSee('Caregiver Jobs in Israel');
        $responsePlacement->assertSee('Competitive Salary');
        $responsePlacement->assertSee('Police Clearance Certificate');
        // Ensure country cards are clickable links to destination placement pages
        $responsePlacement->assertSee(route('placement.germany'));
        $responsePlacement->assertSee(route('placement.uk'));
        $responsePlacement->assertSee(route('placement.saudi-arabia'));
    }

    public function test_international_placement_destination_pages(): void
    {
        // 1. Germany Placement Detail Page
        $resGermany = $this->get('/germany-placement');
        $resGermany->assertStatus(200);
        $resGermany->assertSee('Placement in Germany');
        $resGermany->assertSee('Deutscher Pflegerat');
        $resGermany->assertSee('44,000');
        $resGermany->assertSee('German language proficiency');
        $resGermany->assertSee('GNM Diploma or BSc / MSc Degree');

        // 2. UK Placement Detail Page
        $resUk = $this->get('/uk-placement');
        $resUk->assertStatus(200);
        $resUk->assertSee('Placement in United Kingdom');
        $resUk->assertSee('Nursing and Midwifery Council');
        $resUk->assertSee('CBT');
        $resUk->assertSee('24,910');
        $resUk->assertSee('OET');

        // 3. Saudi Arabia & Gulf Placement Detail Page
        $resSaudi = $this->get('/saudi-arabia-placement');
        $resSaudi->assertStatus(200);
        $resSaudi->assertSee('Placement in Saudi Arabia & Gulf');
        $resSaudi->assertSee('DataFlow');
        $resSaudi->assertSee('Tax-Free');
        $resSaudi->assertSee('Prometric');

        // 4. Aliases and redirects
        $this->get('/placement/germany')->assertRedirect(route('placement.germany'));
        $this->get('/placement/uk')->assertRedirect(route('placement.uk'));
        $this->get('/placement/saudi-arabia')->assertRedirect(route('placement.saudi-arabia'));
        $this->get('/gulf-placement')->assertRedirect(route('placement.saudi-arabia'));
    }

    public function test_courses_index_and_detail(): void
    {
        $response = $this->get('/courses');
        $response->assertStatus(200);

        $responseDetail = $this->get('/courses/msc-automotive-engineering-germany');
        $responseDetail->assertStatus(200);
        $responseDetail->assertSee('Automotive');
    }

    public function test_events_index_and_detail(): void
    {
        $response = $this->get('/events');
        $response->assertStatus(200);

        $responseDetail = $this->get('/events/study-in-germany-free-seminar-aluva');
        $responseDetail->assertStatus(200);
        $responseDetail->assertSee('Seminar');
    }

    public function test_blog_index_and_detail(): void
    {
        $response = $this->get('/blog');
        $response->assertStatus(200);

        $responseDetail = $this->get('/blog/guide-to-german-blocked-accounts');
        $responseDetail->assertStatus(200);
        $responseDetail->assertSee('Blocked Accounts');
    }

    public function test_student_inquiry_submission_stores_in_mysql(): void
    {
        Mail::fake();

        $response = $this->post('/contact', [
            'name' => 'Kavya Nair',
            'email' => 'kavya.test@gmail.com',
            'phone' => '+91 99955 12345',
            'destination' => 'Germany',
            'service_interest' => 'Tuition-Free Admissions',
            'message' => 'Looking for winter intake masters programs in computer science.',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('inquiries', [
            'email' => 'kavya.test@gmail.com',
            'destination' => 'Germany',
        ]);

        Mail::assertSent(InquiryThankYouMail::class, function ($mail) {
            return $mail->hasTo('kavya.test@gmail.com');
        });

        Mail::assertSent(AdminInquiryNotificationMail::class, function ($mail) {
            return $mail->hasTo('alllandtravelsenquiry@gmail.com');
        });

        // Cleanup
        Inquiry::where('email', 'kavya.test@gmail.com')->delete();
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        $response = $this->actingAs($this->adminUser)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Overview');
    }

    public function test_admin_can_create_and_delete_service(): void
    {
        $serviceData = [
            'title' => 'Temporary Test Service',
            'slug' => 'temp-test-service',
            'icon' => '🚀',
            'excerpt' => 'Temporary excerpt for test',
            'description' => '<p>Temporary description</p>',
            'order' => 99,
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->adminUser)->post('/admin/services', $serviceData);
        $response->assertRedirect('/admin/services');
        $this->assertDatabaseHas('services', ['slug' => 'temp-test-service']);

        $service = Service::where('slug', 'temp-test-service')->first();
        $this->actingAs($this->adminUser)->delete("/admin/services/{$service->id}");
        $this->assertDatabaseMissing('services', ['slug' => 'temp-test-service']);
    }

    public function test_admin_can_create_and_delete_course(): void
    {
        $courseData = [
            'title' => 'Test Robotics Engineering',
            'slug' => 'test-robotics-engineering',
            'country' => 'Germany',
            'country_code' => 'DE',
            'degree_level' => 'Master\'s Degree',
            'duration' => '2 Years',
            'tuition_fee' => '€0',
            'excerpt' => 'Test course',
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->adminUser)->post('/admin/courses', $courseData);
        $response->assertRedirect('/admin/courses');
        $this->assertDatabaseHas('courses', ['slug' => 'test-robotics-engineering']);

        $course = Course::where('slug', 'test-robotics-engineering')->first();
        $this->actingAs($this->adminUser)->delete("/admin/courses/{$course->id}");
        $this->assertDatabaseMissing('courses', ['slug' => 'test-robotics-engineering']);
    }

    public function test_admin_can_create_and_delete_event(): void
    {
        $eventData = [
            'title' => 'Test Spot Admission Seminar',
            'slug' => 'test-spot-admission-seminar',
            'type' => 'seminar',
            'event_date' => now()->addDays(10)->format('Y-m-d'),
            'start_time' => '11:00 AM',
            'end_time' => '2:00 PM',
            'location' => 'Aluva Office',
            'mode' => 'offline',
            'seats_available' => 30,
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->adminUser)->post('/admin/events', $eventData);
        $response->assertRedirect('/admin/events');
        $this->assertDatabaseHas('events', ['slug' => 'test-spot-admission-seminar']);

        $event = Event::where('slug', 'test-spot-admission-seminar')->first();
        $this->actingAs($this->adminUser)->delete("/admin/events/{$event->id}");
        $this->assertDatabaseMissing('events', ['slug' => 'test-spot-admission-seminar']);
    }

    public function test_admin_can_create_and_delete_blog(): void
    {
        $blogData = [
            'title' => 'Test Visa Advice Article',
            'slug' => 'test-visa-advice-article',
            'category' => 'Visa Guide',
            'excerpt' => 'Test article excerpt',
            'content' => '<p>Test article content</p>',
            'author' => 'Test Author',
            'is_published' => '1',
        ];

        $response = $this->actingAs($this->adminUser)->post('/admin/blogs', $blogData);
        $response->assertRedirect('/admin/blogs');
        $this->assertDatabaseHas('blogs', ['slug' => 'test-visa-advice-article']);

        $blog = Blog::where('slug', 'test-visa-advice-article')->first();
        $this->actingAs($this->adminUser)->delete("/admin/blogs/{$blog->id}");
        $this->assertDatabaseMissing('blogs', ['slug' => 'test-visa-advice-article']);
    }

    public function test_destinations_detail_pages_load(): void
    {
        $countries = ['germany', 'georgia', 'austria', 'united-kingdom', 'uk', 'tajikistan', 'canada', 'new-zealand'];
        foreach ($countries as $slug) {
            $response = $this->get("/study-abroad/{$slug}");
            $response->assertStatus(200);
            $response->assertSee('Key Advantages');
            $response->assertSee('Admission &');
        }

        // Specific checks for new destinations
        $this->get('/study-abroad/georgia')->assertSee('Nursing');
        $this->get('/study-abroad/austria')->assertSee('Nursing');
        $this->get('/study-abroad/tajikistan')->assertSee('MBBS');
    }

    public function test_admin_can_create_and_delete_destination(): void
    {
        $destData = [
            'name' => 'Test Destination',
            'slug' => 'test-destination-unit',
            'country_code' => 'ZZ',
            'flag' => '🌐',
            'tab_badge' => 'Test Badge',
            'hero_badge' => 'TEST HERO BADGE',
            'eyebrow' => 'Test Eyebrow',
            'title' => 'Study in Test Land — High Quality Education',
            'blurb' => 'Test overview for test destination.',
            'description' => '<p>Test guide for destination higher education.</p>',
            'order' => 99,
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->adminUser)->post('/admin/destinations', $destData);
        $response->assertRedirect('/admin/destinations');
        $this->assertDatabaseHas('destinations', ['slug' => 'test-destination-unit']);

        $dest = Destination::where('slug', 'test-destination-unit')->first();
        $this->actingAs($this->adminUser)->delete("/admin/destinations/{$dest->id}");
        $this->assertDatabaseMissing('destinations', ['slug' => 'test-destination-unit']);
    }

    public function test_contact_page_loads_without_helpline_card(): void
    {
        $response = $this->get('/contact');
        $response->assertStatus(200);
        $response->assertDontSee('Central Helpline &amp; WhatsApp', false);
        $response->assertDontSee('Have urgent questions regarding admission deadlines', false);
    }

    public function test_admin_can_manage_instagram_reels(): void
    {
        // 1. Admin can access reels index
        $indexResp = $this->actingAs($this->adminUser)->get('/admin/reels');
        $indexResp->assertStatus(200);
        $indexResp->assertSee('Instagram Reels');

        // 2. Admin can create a reel
        $reelData = [
            'title' => 'Test Reel Munich Departure',
            'reel_url' => 'https://www.instagram.com/reel/Ctest12345/',
            'description' => 'Test description for unit testing reel module.',
            'location_tag' => 'Germany • Munich Desk',
            'display_order' => 15,
            'status' => '1',
        ];

        $postResp = $this->actingAs($this->adminUser)->post('/admin/reels', $reelData);
        $postResp->assertRedirect('/admin/reels');
        $this->assertDatabaseHas('instagram_reels', ['title' => 'Test Reel Munich Departure']);

        $reel = InstagramReel::where('title', 'Test Reel Munich Departure')->first();
        $this->assertNotNull($reel);

        // 3. Admin can toggle status
        $toggleResp = $this->actingAs($this->adminUser)->patch("/admin/reels/{$reel->id}/toggle");
        $toggleResp->assertRedirect('/admin/reels');
        $this->assertDatabaseHas('instagram_reels', [
            'id' => $reel->id,
            'status' => false,
        ]);

        // 4. Admin can update reel
        $updateResp = $this->actingAs($this->adminUser)->put("/admin/reels/{$reel->id}", array_merge($reelData, [
            'title' => 'Test Reel Munich Departure Updated',
            'status' => '1',
        ]));
        $updateResp->assertRedirect('/admin/reels');
        $this->assertDatabaseHas('instagram_reels', ['title' => 'Test Reel Munich Departure Updated']);

        // 5. Admin can delete reel
        $deleteResp = $this->actingAs($this->adminUser)->delete("/admin/reels/{$reel->id}");
        $deleteResp->assertRedirect('/admin/reels');
        $this->assertDatabaseMissing('instagram_reels', ['id' => $reel->id]);
    }

    public function test_admin_can_manage_google_reviews(): void
    {
        // 1. Admin can access reviews index
        $indexResp = $this->actingAs($this->adminUser)->get('/admin/reviews');
        $indexResp->assertStatus(200);
        $indexResp->assertSee('Verified Google Reviews');

        // 2. Admin can create a review
        $reviewData = [
            'author_name' => 'Dr. Karthik S',
            'rating' => 5,
            'badge' => 'Germany Adaptation',
            'location_tag' => 'Aluva Desk',
            'review_date' => '2 weeks ago',
            'review_text' => 'Seamless adaptation processing and prompt assistance throughout.',
            'display_order' => 99,
            'is_active' => '1',
        ];

        $postResp = $this->actingAs($this->adminUser)->post('/admin/reviews', $reviewData);
        $postResp->assertRedirect('/admin/reviews');
        $this->assertDatabaseHas('reviews', ['author_name' => 'Dr. Karthik S']);

        $rev = Review::where('author_name', 'Dr. Karthik S')->first();
        $this->assertNotNull($rev);

        // 3. Admin can toggle active status
        $toggleResp = $this->actingAs($this->adminUser)->patch("/admin/reviews/{$rev->id}/toggle");
        $toggleResp->assertRedirect('/admin/reviews');
        $this->assertDatabaseHas('reviews', [
            'id' => $rev->id,
            'is_active' => false,
        ]);

        // 4. Admin can update review
        $updateResp = $this->actingAs($this->adminUser)->put("/admin/reviews/{$rev->id}", array_merge($reviewData, [
            'author_name' => 'Dr. Karthik S Updated',
            'is_active' => '1',
        ]));
        $updateResp->assertRedirect('/admin/reviews');
        $this->assertDatabaseHas('reviews', ['author_name' => 'Dr. Karthik S Updated']);

        // 5. Admin can delete review
        $delResp = $this->actingAs($this->adminUser)->delete("/admin/reviews/{$rev->id}");
        $delResp->assertRedirect('/admin/reviews');
        $this->assertDatabaseMissing('reviews', ['id' => $rev->id]);
    }

    public function test_about_page_shows_google_reviews(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
        $response->assertSee('Verified Google Reviews');
        $response->assertSee('401+ Google Reviews');
    }
}

