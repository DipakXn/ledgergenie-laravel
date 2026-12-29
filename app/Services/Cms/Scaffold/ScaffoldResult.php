<?php

namespace App\Services\Cms\Scaffold;

final class ScaffoldResult
{
    public function __construct(
        public readonly string $bladePath,
        public readonly string $cssPath,
        public readonly bool $bladeCreated,
        public readonly bool $cssCreated,
        public readonly bool $skipped = false,
    ) {}

    /**
     * @return list<string>
     */
    public function createdPaths(): array
    {
        $paths = [];

        if ($this->bladeCreated) {
            $paths[] = $this->bladePath;
        }

        if ($this->cssCreated) {
            $paths[] = $this->cssPath;
        }

        return $paths;
    }

    public function bladeState(): string
    {
        return $this->bladeCreated ? 'created' : 'already existed';
    }

    public function cssState(): string
    {
        return $this->cssCreated ? 'created' : 'already existed';
    }

    public function displayBlade(): string
    {
        return self::displayPath($this->bladePath);
    }

    public function displayCss(): string
    {
        return self::displayPath($this->cssPath);
    }

    public static function displayPath(string $absolute): string
    {
        $base = rtrim(str_replace('\\', '/', base_path()), '/').'/';
        $normalized = str_replace('\\', '/', $absolute);

        return str_starts_with($normalized, $base)
            ? substr($normalized, strlen($base))
            : $normalized;
    }
}
