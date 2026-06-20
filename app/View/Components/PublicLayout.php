<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class PublicLayout extends Component
{
    public string $pageTitle;
    public string $metaDescription;
    public array $breadcrumbs;
    public bool $showCta;

    public function __construct(
        string $pageTitle = '',
        string $metaDescription = '',
        array $breadcrumbs = [],
        bool $showCta = true,
    ) {
        $this->pageTitle = $pageTitle;
        $this->metaDescription = $metaDescription;
        $this->breadcrumbs = $breadcrumbs;
        $this->showCta = $showCta;
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.public');
    }
}
