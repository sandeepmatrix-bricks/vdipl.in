<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FormSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        // Pretend Google reCAPTCHA always verifies successfully.
        Http::fake([
            'www.google.com/*' => Http::response(['success' => true], 200),
        ]);
    }

    /** Hidden anti-spam fields a real (human) submission would carry. */
    private function guardFields(int $ageSeconds = 30, string $honeypot = ''): array
    {
        return [
            'company_website' => $honeypot, // honeypot: empty for humans
            'form_ts'         => Crypt::encryptString((string) (time() - $ageSeconds)),
        ];
    }

    public function test_contact_form_stores_enquiry_and_shows_in_admin(): void
    {
        $payload = array_merge($this->guardFields(), [
            'FirstName'            => 'John Tester',
            'Email'                => 'john@example.com',
            'PhoneNumber'          => '9876543210',
            'user_message'         => 'I would like a quotation for a project.',
            'g-recaptcha-response' => 'test-token',
        ]);

        $this->post(route('send.contact'), $payload)
            ->assertRedirect(route('thank.you'));

        $this->assertDatabaseHas('enquiries', [
            'type'  => 'contact',
            'name'  => 'John Tester',
            'email' => 'john@example.com',
            'phone' => '9876543210',
        ]);

        // Appears in the admin Contact Enquiries list.
        $this->actingAs(User::factory()->create())
            ->get(route('manage-enquiries.index', ['type' => 'contact']))
            ->assertOk()
            ->assertSee('John Tester')
            ->assertSee('john@example.com');
    }

    public function test_service_form_stores_enquiry_with_service_name_and_shows_in_admin(): void
    {
        $payload = array_merge($this->guardFields(), [
            'FirstName'            => 'Asha Client',
            'Email'                => 'asha@example.com',
            'PhoneNumber'          => '9123456780',
            'user_message'         => 'Please share details for this service.',
            'service_name'         => 'Piling Works',
            'g-recaptcha-response' => 'test-token',
        ]);

        $this->post(route('send.service'), $payload)
            ->assertRedirect(route('thank.you'));

        $this->assertDatabaseHas('enquiries', [
            'type'         => 'service',
            'name'         => 'Asha Client',
            'email'        => 'asha@example.com',
            'service_name' => 'Piling Works',
        ]);

        // Appears in the admin Service Enquiries list (grouped by service name).
        $this->actingAs(User::factory()->create())
            ->get(route('manage-enquiries.index', ['type' => 'service']))
            ->assertOk()
            ->assertSee('Piling Works')      // group header
            ->assertSee('asha@example.com');
    }

    public function test_job_application_stores_record_and_resume_and_shows_in_admin(): void
    {
        Storage::fake('local');

        $resume = UploadedFile::fake()->create('cv.pdf', 120, 'application/pdf');

        $payload = array_merge($this->guardFields(), [
            'name'                 => 'Ravi Kumar',
            'email'                => 'ravi@example.com',
            'phone'                => '9988776655',
            'subject'              => 'Application for Site Engineer',
            'role'                 => 'Site Engineer',
            'message'              => 'Please find my resume attached.',
            'g-recaptcha-response' => 'test-token',
            'doc'                  => $resume,
        ]);

        $this->post(route('job.apply'), $payload)
            ->assertRedirect(route('thank.you'));

        $this->assertDatabaseHas('job_applications', [
            'first_name' => 'Ravi',
            'last_name'  => 'Kumar',
            'email'      => 'ravi@example.com',
            'job_role'   => 'Site Engineer',
        ]);

        // Resume file was actually stored on the private disk.
        $app = JobApplication::first();
        $this->assertNotNull($app->resume_path);
        Storage::disk('local')->assertExists($app->resume_path);

        // Appears in the admin Job Applications list (grouped by role).
        $this->actingAs(User::factory()->create())
            ->get(route('manage-job-applications.index'))
            ->assertOk()
            ->assertSee('Site Engineer')     // group header
            ->assertSee('ravi@example.com');
    }

    public function test_honeypot_blocks_spam_and_stores_nothing(): void
    {
        $payload = array_merge($this->guardFields(30, 'http://spam-bot.example'), [
            'FirstName'            => 'Spam Bot',
            'Email'                => 'bot@spam.example',
            'PhoneNumber'          => '9000000000',
            'user_message'         => 'buy cheap stuff',
            'g-recaptcha-response' => 'test-token',
        ]);

        // Bot is redirected as if successful, but nothing is persisted.
        $this->post(route('send.contact'), $payload)
            ->assertRedirect(route('thank.you'));

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_too_fast_submission_is_blocked(): void
    {
        // Submitted 1 second after the form was rendered → bot-like.
        $payload = array_merge($this->guardFields(1), [
            'FirstName'            => 'Too Fast',
            'Email'                => 'fast@example.com',
            'PhoneNumber'          => '9000000001',
            'user_message'         => 'instant submit',
            'g-recaptcha-response' => 'test-token',
        ]);

        $this->post(route('send.contact'), $payload)
            ->assertRedirect(route('thank.you'));

        $this->assertDatabaseCount('enquiries', 0);
    }
}
