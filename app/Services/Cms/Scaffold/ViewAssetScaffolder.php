<?php

namespace App\Services\Cms\Scaffold;

use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

final class ViewAssetScaffolder
{
    public const KEY_PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    public function scaffold(ScaffoldTarget $target): ScaffoldResult
    {
        $this->assertKey($target->key);

        $created = [];

        try {
            $blade = $this->writeIfMissing(
                $target->viewsDirectory,
                $target->key.'.blade.php',
                $target->bladeContents,
            );

            if ($blade['created']) {
                $created[] = $blade['path'];
            }

            $css = $this->writeIfMissing(
                $target->cssDirectory,
                $target->key.'.css',
                $target->cssContents,
            );

            if ($css['created']) {
                $created[] = $css['path'];
            }

            return new ScaffoldResult(
                bladePath: $blade['path'],
                cssPath: $css['path'],
                bladeCreated: $blade['created'],
                cssCreated: $css['created'],
            );
        } catch (Throwable $exception) {
            $this->deleteCreated($created);

            throw $exception;
        }
    }

    public function assertKey(string $key): void
    {
        if (! preg_match(self::KEY_PATTERN, $key)) {
            throw new InvalidArgumentException('The scaffold file name is not valid.');
        }
    }

    /**
     * Remove files this attempt created. Existing files are never passed here.
     *
     * @param  list<string>  $paths
     */
    public function deleteCreated(array $paths): void
    {
        $allowed = array_values(array_filter([
            $this->realDirectory((string) config('cms.scaffold.pages.views')),
            $this->realDirectory((string) config('cms.scaffold.pages.css')),
        ]));

        foreach ($paths as $path) {
            if (! is_string($path) || ! is_file($path)) {
                continue;
            }

            $directory = $this->realDirectory(dirname($path));

            if ($directory === null || ! in_array($directory, $allowed, true)) {
                Log::warning('Refused to remove a scaffold file outside the target directories.', [
                    'path' => $path,
                ]);

                continue;
            }

            if (! @unlink($path)) {
                Log::warning('Could not remove a scaffold file after a failed page create.', [
                    'path' => $path,
                ]);
            }
        }
    }

    /**
     * @return array{path: string, created: bool}
     */
    private function writeIfMissing(string $directory, string $filename, string $contents): array
    {
        $directory = $this->ensureDirectory($directory);
        $filename = basename(str_replace('\\', '/', $filename));
        $path = $directory.DIRECTORY_SEPARATOR.$filename;
        $this->assertInside($directory, $path);

        if (is_file($path)) {
            return ['path' => $path, 'created' => false];
        }

        $temporary = $directory.DIRECTORY_SEPARATOR.'.'.$filename.'.'.bin2hex(random_bytes(4)).'.tmp';
        $this->assertInside($directory, $temporary);

        try {
            if (file_put_contents($temporary, $contents) === false) {
                throw new RuntimeException('Could not write the scaffold file.');
            }

            if (! @rename($temporary, $path)) {
                throw new RuntimeException('Could not place the scaffold file.');
            }
        } catch (Throwable $exception) {
            if (is_file($temporary)) {
                @unlink($temporary);
            }

            throw $exception;
        }

        return ['path' => $path, 'created' => true];
    }

    private function ensureDirectory(string $directory): string
    {
        $directory = rtrim($directory, '/\\');

        if ($directory === '' || str_contains($directory, "\0")) {
            throw new InvalidArgumentException('The scaffold directory is not valid.');
        }

        if (is_file($directory)) {
            throw new RuntimeException('The scaffold directory is not a directory.');
        }

        if (! is_dir($directory) && ! @mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException('Could not create the scaffold directory.');
        }

        $real = $this->realDirectory($directory);

        if ($real === null) {
            throw new RuntimeException('The scaffold directory is not available.');
        }

        return $real;
    }

    private function assertInside(string $directory, string $path): void
    {
        $realDirectory = $this->realDirectory($directory);
        $parent = $this->realDirectory(dirname($path));

        if ($realDirectory === null || $parent === null || $parent !== $realDirectory) {
            throw new InvalidArgumentException('The scaffold path leaves the target directory.');
        }
    }

    private function realDirectory(string $directory): ?string
    {
        if ($directory === '' || ! is_dir($directory)) {
            return null;
        }

        $real = realpath($directory);

        return $real === false ? null : $real;
    }
}
