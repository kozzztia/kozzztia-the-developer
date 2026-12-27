<?php

namespace App\Support;

use App\Models\Experience;
use App\Models\Project;
use App\Models\Setting;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Тримає контент у двох місцях однаковим: база (з нею працює адмінка)
 * і JSON у папці content (він їде в git, з нього збирається сайт).
 */
class ContentStore
{
    private const PROJECT_FIELDS = [
        'slug', 'title', 'summary', 'body', 'role', 'year', 'url', 'repo_url',
        'image', 'is_featured', 'is_placeholder', 'is_published', 'sort',
    ];

    private const EXPERIENCE_FIELDS = ['kind', 'title', 'place', 'period', 'body', 'sort'];

    /** База → JSON. */
    public function export(): void
    {
        $this->write('settings', Setting::values());

        $this->write('projects', Project::with('technologies')->orderBy('sort')->orderBy('id')->get()
            ->map(fn (Project $project) => $project->only(self::PROJECT_FIELDS) + [
                'technologies' => $project->technologies->pluck('name')->all(),
            ])->all());

        $this->write('experiences', Experience::orderBy('kind')->orderBy('sort')->orderBy('id')->get()
            ->map(fn (Experience $experience) => $experience->only(self::EXPERIENCE_FIELDS))->all());
    }

    /** JSON → база. Чого немає в JSON, того не стане і в базі. */
    public function import(): void
    {
        $settings = $this->read('settings');
        $projects = $this->read('projects');
        $experiences = $this->read('experiences');

        DB::transaction(function () use ($settings, $projects, $experiences) {
            Setting::store($settings);

            foreach ($projects as $data) {
                $project = Project::updateOrCreate(['slug' => $data['slug']], Arr::only($data, self::PROJECT_FIELDS));
                $project->syncTechnologies($data['technologies'] ?? []);
            }

            Project::whereNotIn('slug', array_column($projects, 'slug'))->delete();

            Experience::query()->delete();
            foreach ($experiences as $data) {
                Experience::create(Arr::only($data, self::EXPERIENCE_FIELDS));
            }
        });
    }

    private function path(string $name): string
    {
        return config('site.content_path')."/{$name}.json";
    }

    private function read(string $name): array
    {
        return File::json($this->path($name), JSON_THROW_ON_ERROR);
    }

    private function write(string $name, array $data): void
    {
        File::ensureDirectoryExists(config('site.content_path'));
        File::put($this->path($name), json_encode(
            $data,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR,
        )."\n");
    }
}
