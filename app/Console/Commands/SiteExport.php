<?php

namespace App\Console\Commands;

use App\Models\Project;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use RuntimeException;

#[Signature('site:export {--url= : Адреса готового сайту, наприклад https://kozzztia.netlify.app}')]
#[Description('Зібрати статичну версію сайту в папку dist')]
class SiteExport extends Command
{
    /** Папки й файли з public, які потрібні готовому сайту. */
    private const PUBLIC_FILES = ['build', 'assets', 'uploads', 'favicon.ico', 'favicon.svg', 'apple-touch-icon.png', '_headers'];

    public function handle(Kernel $kernel): int
    {
        $url = rtrim($this->option('url') ?: config('app.url'), '/');
        $dist = config('site.export_path');

        config(['site.static' => true, 'app.debug' => false, 'session.driver' => 'array']);
        URL::forceRootUrl($url);
        URL::forceScheme(parse_url($url, PHP_URL_SCHEME));
        Vite::useHotFile(storage_path('framework/no-hot-file'));

        File::deleteDirectory($dist);
        File::ensureDirectoryExists($dist);

        $paths = ['/', '/projects', '/graphics', '/about'];
        foreach (Project::visible()->real()->pluck('slug') as $slug) {
            $paths[] = "/projects/{$slug}";
        }

        foreach ($paths as $path) {
            $response = $kernel->handle(Request::create($path));

            if ($response->getStatusCode() !== 200) {
                throw new RuntimeException("Сторінка {$path} відповіла {$response->getStatusCode()}.");
            }

            $folder = $dist.rtrim($path, '/');
            File::ensureDirectoryExists($folder);
            File::put($folder.'/index.html', $response->getContent());
            $this->components->twoColumnDetail($path, 'OK');
        }

        File::put($dist.'/404.html', view('errors.404')->render());
        File::put($dist.'/robots.txt', "User-agent: *\nAllow: /\n\nSitemap: {$url}/sitemap.xml\n");
        File::put($dist.'/sitemap.xml', view('sitemap', ['urls' => array_map(fn ($path) => $url.($path === '/' ? '/' : $path.'/'), $paths)])->render());

        foreach (self::PUBLIC_FILES as $name) {
            $source = public_path($name);
            match (true) {
                File::isDirectory($source) => File::copyDirectory($source, "{$dist}/{$name}"),
                File::exists($source) => File::copy($source, "{$dist}/{$name}"),
                default => null,
            };
        }

        $this->components->info('Сайт зібрано в '.$dist);

        return self::SUCCESS;
    }
}
