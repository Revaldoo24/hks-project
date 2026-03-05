<?php

namespace Tests\Feature;

use App\Models\Applicant;
use App\Models\Article;
use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CorporateWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_invalid_locale_redirects_to_id_home(): void
    {
        $this->get('/fr')->assertRedirect('/id');
    }

    public function test_only_published_article_is_visible_in_public_listing(): void
    {
        Article::query()->create([
            'slug' => 'draft-article',
            'title' => ['id' => 'Draft', 'en' => 'Draft'],
            'excerpt' => ['id' => 'Draft excerpt', 'en' => 'Draft excerpt'],
            'content' => ['id' => 'Draft content', 'en' => 'Draft content'],
            'status' => 'draft',
            'published_at' => null,
        ]);

        Article::query()->create([
            'slug' => 'published-article',
            'title' => ['id' => 'Published', 'en' => 'Published'],
            'excerpt' => ['id' => 'Published excerpt', 'en' => 'Published excerpt'],
            'content' => ['id' => 'Published content', 'en' => 'Published content'],
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $response = $this->get('/id/articles');

        $response->assertOk();
        $response->assertSee('Published');
        $response->assertDontSee('Draft');
    }

    public function test_public_application_stores_applicant_and_cv_file(): void
    {
        Storage::fake('private');

        $job = Job::factory()->create([
            'slug' => 'qa-engineer',
            'status' => 'open',
            'published_at' => now()->subDay(),
            'closes_at' => now()->addDay(),
        ]);

        $response = $this->post('/id/careers/'.$job->slug.'/apply', [
            'locale' => 'id',
            'full_name' => 'Pelamar Test',
            'email' => 'pelamar@example.com',
            'phone' => '08123456789',
            'domicile' => 'Jakarta',
            'cover_letter' => 'Saya tertarik bergabung.',
            'website' => '',
            'cv' => UploadedFile::fake()->create('cv.pdf', 200, 'application/pdf'),
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('applicants', [
            'job_id' => $job->id,
            'email' => 'pelamar@example.com',
        ]);

        $applicant = Applicant::query()->first();
        $this->assertNotNull($applicant);
        Storage::disk('private')->assertExists($applicant->cv_path);
    }

    public function test_closed_job_cannot_be_applied(): void
    {
        $job = Job::factory()->create([
            'slug' => 'closed-job',
            'status' => 'closed',
            'published_at' => now()->subDay(),
            'closes_at' => now()->subHour(),
        ]);

        $response = $this->from('/id/careers/'.$job->slug)->post('/id/careers/'.$job->slug.'/apply', [
            'locale' => 'id',
            'full_name' => 'Pelamar Test',
            'email' => 'pelamar2@example.com',
            'phone' => '08123456789',
            'website' => '',
            'cv' => UploadedFile::fake()->create('cv.pdf', 200, 'application/pdf'),
        ]);

        $response->assertRedirect('/id/careers/'.$job->slug);
        $this->assertDatabaseMissing('applicants', [
            'email' => 'pelamar2@example.com',
        ]);
    }

    public function test_admin_can_export_applicants_to_xlsx(): void
    {
        $user = User::factory()->create();
        $job = Job::factory()->create();
        Applicant::factory()->create(['job_id' => $job->id]);

        $response = $this
            ->actingAs($user)
            ->get('/admin/applicants/export?job_id='.$job->id);

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_guest_cannot_download_cv(): void
    {
        $job = Job::factory()->create();
        $applicant = Applicant::factory()->create(['job_id' => $job->id]);

        $this->get('/admin/applicants/'.$applicant->id.'/cv')
            ->assertRedirect('/admin/login');
    }
}
