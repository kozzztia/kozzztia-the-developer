<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_open(): void
    {
        $this->seed();
        $this->withoutVite();

        foreach (['/', '/projects', '/projects/stolen-life', '/graphics', '/about'] as $path) {
            $this->get($path)->assertOk();
        }

        $this->get('/projects/soon-1')->assertNotFound();
        $this->get('/projects/nope')->assertNotFound();
    }
}
