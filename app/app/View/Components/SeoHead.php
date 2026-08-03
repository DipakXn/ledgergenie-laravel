<?php

namespace App\View\Components;

use App\Services\Seo\Contracts\SeoableInterface;
use App\Services\Seo\SeoData;
use App\Services\Seo\SeoService;
use Illuminate\View\Component;
use Illuminate\View\View;

class SeoHead extends Component
{
    public SeoData $seoData;

    /**
     * Create a new component instance.
     */
    public function __construct(
        ?SeoableInterface $seoable = null,
        array $overrides = [],
        ?SeoService $seoService = null
    ) {
        $seoService ??= app(SeoService::class);
        $this->seoData = $seoService->generate($seoable, $overrides);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('components.seo-head');
    }
}
