<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class PageController extends Controller
{
    public function home(): View
    {
        $projects = Project::visible()->get();

        return view('pages.home', [
            'featured' => $projects->where('is_featured', true)->take(4),
            // У слайдері всі пет-проєкти, а коти-заглушки йдуть після кожного четвертого.
            'pets' => $this->mixInCats(
                $projects->where('is_featured', false)->where('is_placeholder', false),
                $projects->where('is_placeholder', true)->values(),
            ),
        ]);
    }

    private function mixInCats(Collection $pets, Collection $cats): Collection
    {
        return $pets->chunk(4)->flatMap(
            fn (Collection $group, int $index) => $group->concat($cats->has($index) ? [$cats[$index]] : []),
        );
    }

    public function graphics(): View
    {
        return view('pages.graphics');
    }

    public function about(): View
    {
        return view('pages.about', [
            'experiences' => Experience::orderBy('sort')->orderBy('id')->get()->groupBy('kind'),
        ]);
    }
}
