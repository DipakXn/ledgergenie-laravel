<?php

namespace Tests\Unit;

use App\Services\Maintenance\CompiledViewsService;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class CompiledViewsServiceTest extends TestCase
{
    public function test_clear_compiled_views_removes_files_from_compiled_directory(): void
    {
        $compiledPath = config('view.compiled');
        File::ensureDirectoryExists($compiledPath);

        $compiledFile = $compiledPath.DIRECTORY_SEPARATOR.'test-compiled-view.php';
        File::put($compiledFile, '<?php echo "compiled";');

        app(CompiledViewsService::class)->clearCompiledViews();

        $this->assertFileDoesNotExist($compiledFile);
    }
}
