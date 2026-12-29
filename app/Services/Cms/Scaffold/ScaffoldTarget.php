<?php

namespace App\Services\Cms\Scaffold;

final class ScaffoldTarget
{
    public function __construct(
        public readonly string $key,
        public readonly string $viewsDirectory,
        public readonly string $cssDirectory,
        public readonly string $bladeContents,
        public readonly string $cssContents,
    ) {}
}
