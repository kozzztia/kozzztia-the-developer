<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private string $temp;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        // Тести працюють на копії, щоб не чіпати справжній контент.
        $this->temp = storage_path('framework/testing/'.uniqid());
        File::copyDirectory(base_path('content'), $this->temp.'/content');
        config(['site.content_path' => $this->temp.'/content', 'site.uploads_path' => $this->temp.'/uploads']);
        $this->seed();
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->temp);
        parent::tearDown();
    }

    public function test_guest_is_sent_to_login(): void
    {
        foreach (['/admin/projects', '/admin/experiences', '/admin/settings', '/admin/messages'] as $path) {
            $this->get($path)->assertRedirect('/admin/login');
        }

        $this->delete('/admin/projects/1')->assertRedirect('/admin/login');
        $this->assertNotNull(Project::find(1));
    }

    public function test_login(): void
    {
        $user = User::factory()->create(['password' => 'long-password']);

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'long-password'])->assertRedirect('/admin/projects');
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_pages_open(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['projects', 'projects/create', 'projects/1/edit', 'experiences', 'experiences/create', 'experiences/1/edit', 'settings', 'messages'] as $path) {
            $this->get('/admin/'.$path)->assertOk();
        }
    }

    public function test_new_project_appears_on_site_and_in_json(): void
    {
        $this->actingAs(User::factory()->create())->post('/admin/projects', [
            'title' => 'Мій новий сайт',
            'summary' => 'Опис',
            'body' => "<script>alert(1)</script>\n\n**жирний**",
            'technologies' => 'Laravel, Vue, Laravel',
            'image' => UploadedFile::fake()->image('shot.png', 800, 600),
            'sort' => 5,
            'is_published' => '1',
        ])->assertRedirect('/admin/projects');

        $project = Project::firstWhere('title', 'Мій новий сайт');
        $this->assertFileExists($this->temp.'/uploads/'.basename($project->image));
        $this->assertCount(2, $project->technologies);

        $this->get('/projects/'.$project->slug)->assertOk()
            ->assertSee('<strong>жирний</strong>', false)
            ->assertDontSee('<script>alert(1)', false);

        $json = collect(File::json($this->temp.'/content/projects.json'))->firstWhere('slug', $project->slug);
        $this->assertSame(['Laravel', 'Vue'], $json['technologies']);
    }

    public function test_dangerous_link_and_file_are_rejected(): void
    {
        $this->actingAs(User::factory()->create())->post('/admin/projects', [
            'title' => 'X', 'summary' => 'X', 'sort' => 0,
            'url' => 'javascript:alert(1)',
            'image' => UploadedFile::fake()->create('shell.php', 1),
        ])->assertSessionHasErrors(['url', 'image']);
    }

    public function test_telegram_nick_becomes_link(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['@kozzztia', 'kozzztia', 't.me/kozzztia', 'https://t.me/kozzztia'] as $value) {
            $this->put('/admin/settings', ['telegram' => $value] + Setting::values())->assertSessionHasNoErrors();
            $this->assertSame('https://t.me/kozzztia', Setting::find('telegram')->value);
        }

        $this->put('/admin/settings', ['telegram' => 'javascript:alert(1)'] + Setting::values())->assertSessionHasErrors('telegram');
    }

    public function test_deleted_project_leaves_json(): void
    {
        $this->actingAs(User::factory()->create())->delete('/admin/projects/'.Project::firstWhere('slug', 'timer')->id);

        $this->assertNotContains('timer', array_column(File::json($this->temp.'/content/projects.json'), 'slug'));
    }
}
