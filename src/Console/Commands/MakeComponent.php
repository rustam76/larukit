<?php

namespace Larukit\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

class MakeComponent extends Command
{
    protected $signature = 'larukit:make {name : Nama komponen}';
    protected $description = 'Generate Blade component untuk LaruKit';

    public function handle()
    {
        $name = Str::studly($this->argument('name')); // ex: button -> Button
        $filesystem = new Filesystem;

        // Path untuk class
        $classPath = base_path("packages/larukit/src/Components/{$name}.php");
        // Path untuk view
        $viewPath = base_path("packages/larukit/resources/views/components/".Str::kebab($name).".blade.php");

        // Cek folder
        $filesystem->ensureDirectoryExists(dirname($classPath));
        $filesystem->ensureDirectoryExists(dirname($viewPath));

        // Isi class template
        $classTemplate = <<<PHP
        <?php

        namespace Larukit\Components;

        use Illuminate\View\Component;

        class {$name} extends Component
        {
            public function render()
            {
                return view('larukit::components.'.Str::kebab("{$name}"));
            }
        }
        PHP;

        // Isi view template
        $viewTemplate = <<<BLADE
        <div>
            <!-- {$name} component -->
        </div>
        BLADE;

        // Tulis file
        $filesystem->put($classPath, $classTemplate);
        $filesystem->put($viewPath, $viewTemplate);

        $this->info("Komponen {$name} berhasil dibuat!");
    }
}
