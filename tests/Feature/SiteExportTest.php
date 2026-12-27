<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class SiteExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_static_site_is_built(): void
    {
        $this->seed();
        $this->withoutVite();
        $dist = storage_path('framework/testing/dist');
        config(['site.export_path' => $dist]);

        $this->artisan('site:export', ['--url' => 'https://example.netlify.app'])->assertSuccessful();

        $home = File::get($dist.'/index.html');
        $this->assertStringContainsString('action="/.netlify/functions/contact"', $home);
        $this->assertStringContainsString('https://example.netlify.app/projects', $home);
        $this->assertStringNotContainsString('localhost', $home);
        $this->assertStringNotContainsString('_token', $home);

        $this->assertFileExists($dist.'/projects/stolen-life/index.html');
        $this->assertFileExists($dist.'/404.html');
        $this->assertDirectoryDoesNotExist($dist.'/admin');
        $this->assertFileDoesNotExist($dist.'/index.php');

        File::deleteDirectory($dist);
    }
}
