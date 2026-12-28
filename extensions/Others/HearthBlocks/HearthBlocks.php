<?php

namespace Paymenter\Extensions\Others\HearthBlocks;

use App\Attributes\ExtensionMeta;
use App\Classes\Extension\Extension;
use App\Helpers\ExtensionHelper;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Livewire\Livewire;
use Paymenter\Extensions\Others\HearthBlocks\Livewire\Pages\Show;
use Paymenter\Extensions\Others\HearthBlocks\Models\HearthPage;

#[ExtensionMeta(
    name: 'HearthBlocks',
    description: 'WordPress-style page & block editor — build pages from configurable blocks (hero, stats, live game catalog, live pricing, features, FAQ, CTA, rich text, embed).',
    version: '1.2.0',
    author: 'Blamdom',
)]
class HearthBlocks extends Extension
{
    public function installed()
    {
        ExtensionHelper::runMigrations('extensions/Others/HearthBlocks/database/migrations');
    }

    public function uninstalled()
    {
        ExtensionHelper::rollbackMigrations('extensions/Others/HearthBlocks/database/migrations');
    }

    public function boot()
    {
        require __DIR__ . '/routes/web.php';
        View::addNamespace('hearthblocks', __DIR__ . '/resources/views');

        // Raw-HTML blocks make page editing a privileged act — enforce the
        // registered permissions (see Policies/HearthPagePolicy).
        Gate::policy(HearthPage::class, Policies\HearthPagePolicy::class);

        Livewire::component('hearthblocks.show', Show::class);
        Livewire::component('hearthblocks.edit', Livewire\Pages\Edit::class);

        // Published pages appear in the site navigation (same shape as the
        // built-in Shop entry: children carry route+params, parent has no url).
        Event::listen('navigation', function () {
            $pages = HearthPage::where('published', true)->orderBy('sort')->get();

            if ($pages->isEmpty()) {
                return;
            }

            return [
                'name' => 'Pages',
                'icon' => 'ri-file-text-line',
                'separator' => true,
                'children' => $pages->map(fn ($page) => [
                    'name' => $page->title,
                    'route' => 'hearthblocks.page',
                    'params' => ['page' => $page->slug],
                ])->toArray(),
            ];
        });

        Event::listen('permissions', function () {
            return [
                'admin.hearthblocks.view' => 'View HearthBlocks pages',
                'admin.hearthblocks.create' => 'Create HearthBlocks pages',
                'admin.hearthblocks.update' => 'Update HearthBlocks pages',
                'admin.hearthblocks.delete' => 'Delete HearthBlocks pages',
            ];
        });
    }
}