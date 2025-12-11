<?php

namespace QuickerFaster\LaravelUI\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class InstallCommand extends Command
{
    protected $signature = 'quickerfaster:install 
                            {--force : Overwrite existing files}';

    protected $description = 'Install QuickerFaster Laravel UI package';

    public function handle()
    {
        $this->info('Installing QuickerFaster Laravel UI...');

        $this->ensureDirectoriesExist(); // Add this line


        $this->installAssets();
        $this->installLivewireComponents();
        $this->installBladeComponents();
        $this->installLayout();
        $this->updateAppLayout();

        $this->info('QuickerFaster Laravel UI installed successfully!');
        $this->line('');
        $this->info('Available Livewire components:');
        $this->line('• <livewire:quickerfaster.counter />');
        $this->line('• <livewire:quickerfaster.todo-list />');
        $this->line('• <livewire:quickerfaster.profile.update-profile />');
        $this->line('• <livewire:quickerfaster.profile.update-password />');
        $this->line('');
        $this->info('Available Blade components:');
        $this->line('• <x-quickerfaster-alert />');
        $this->line('• <x-quickerfaster-card />');
        $this->line('• <x-quickerfaster-modal />');
    }


    // Add this method to the InstallCommand class
    protected function ensureDirectoriesExist()
    {
        $directories = [
            public_path('vendor/quickerfaster/css'),
            public_path('vendor/quickerfaster/js'),
            resource_path('views/vendor/quickerfaster/layouts'),
        ];

        foreach ($directories as $directory) {
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }
        }
    }



    protected function installAssets()
    {
        $this->info('Publishing assets...');

        // Create assets directory
        if (!File::exists(public_path('vendor/quickerfaster'))) {
            File::makeDirectory(public_path('vendor/quickerfaster'), 0755, true);
        }

        // Copy CSS
        $cssSource = __DIR__ . '/../../resources/assets/css/quickerfaster.css';
        $cssTarget = public_path('vendor/quickerfaster/css/quickerfaster.css');

        if (!File::exists($cssTarget) || $this->option('force')) {
            File::copy($cssSource, $cssTarget);
            $this->line('✓ CSS assets installed');
        }

        // Copy JS
        $jsSource = __DIR__ . '/../../resources/assets/js/quickerfaster.js';
        $jsTarget = public_path('vendor/quickerfaster/js/quickerfaster.js');

        if (!File::exists($jsTarget) || $this->option('force')) {
            File::copy($jsSource, $jsTarget);
            $this->line('✓ JS assets installed');
        }
    }

    protected function installLivewireComponents()
    {
        $this->info('Installing Livewire components...');

        // Create Livewire components directory
        $livewirePath = app_path('Livewire/QuickerFaster');
        if (!File::exists($livewirePath)) {
            File::makeDirectory($livewirePath, 0755, true);
        }

        // We don't copy component files since they're registered from the package
        // This ensures they remain encapsulated in the package
        $this->line('✓ Livewire components registered');
    }

    protected function installBladeComponents()
    {
        $this->info('Installing Blade components...');

        // Blade components are loaded from package views
        $this->line('✓ Blade components registered');
    }

    protected function installLayout()
    {
        $this->info('Installing layout files...');

        // Copy layout file
        $layoutSource = __DIR__ . '/../../resources/views/layouts/app.blade.php';
        $layoutTarget = resource_path('views/layouts/app.blade.php');

        if (!File::exists(dirname($layoutTarget))) {
            File::makeDirectory(dirname($layoutTarget), 0755, true);
        }

        if (!File::exists($layoutTarget) || $this->option('force')) {
            File::copy($layoutSource, $layoutTarget);
            $this->line('✓ Layout installed at ' . $layoutTarget);
        }
    }

    protected function updateAppLayout()
    {
        $this->info('Updating application layout...');

        $layoutPath = resource_path('views/layouts/app.blade.php');

        if (File::exists($layoutPath)) {
            $content = File::get($layoutPath);

            // Add QuickerFaster CSS if not present
            if (!str_contains($content, 'quickerfaster.css')) {
                $cssLink = "\n    <!-- QuickerFaster UI CSS -->\n" .
                    "    <link rel=\"stylesheet\" href=\"{{ asset('vendor/quickerfaster/css/quickerfaster.css') }}\">";

                // Insert after Bootstrap CSS
                $content = str_replace(
                    '<!-- Bootstrap Icons -->',
                    "<!-- Bootstrap Icons -->{$cssLink}",
                    $content
                );

                File::put($layoutPath, $content);
                $this->line('✓ Added QuickerFaster CSS to layout');
            }

            // Add QuickerFaster JS if not present
            if (!str_contains($content, 'quickerfaster.js')) {
                $jsScript = "\n    <!-- QuickerFaster UI JS -->\n" .
                    "    <script src=\"{{ asset('vendor/quickerfaster/js/quickerfaster.js') }}\"></script>";

                // Insert before @stack('scripts')
                $content = str_replace(
                    '@stack(\'scripts\')',
                    "{$jsScript}\n    @stack('scripts')",
                    $content
                );

                File::put($layoutPath, $content);
                $this->line('✓ Added QuickerFaster JS to layout');
            }
        }
    }
}