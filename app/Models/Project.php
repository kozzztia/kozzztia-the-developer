<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    protected $fillable = [
        'slug', 'title', 'summary', 'body', 'role', 'year', 'url', 'repo_url',
        'image', 'is_featured', 'is_placeholder', 'is_published', 'sort',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'is_featured' => 'boolean',
            'is_placeholder' => 'boolean',
            'is_published' => 'boolean',
            'sort' => 'integer',
        ];
    }

    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class)->orderBy('name');
    }

    /** Те, що бачить відвідувач, у потрібному порядку. */
    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->where('is_published', true)->with('technologies')->orderBy('sort')->orderBy('id');
    }

    /** Проєкти зі своєю сторінкою: заглушки її не мають. */
    #[Scope]
    protected function real(Builder $query): void
    {
        $query->where('is_placeholder', false);
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset($this->image) : null;
    }

    /** @param array<int, string> $names */
    public function syncTechnologies(array $names): void
    {
        $ids = collect($names)
            ->map(fn (string $name) => trim($name))
            ->filter()
            ->unique()
            ->map(fn (string $name) => Technology::firstOrCreate(['name' => $name])->id);

        $this->technologies()->sync($ids);

        Technology::doesntHave('projects')->delete();
    }
}
