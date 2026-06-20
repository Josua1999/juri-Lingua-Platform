<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class PanelLayout extends Component
{
    public function __construct(
        public string $pageTitle = 'Dashboard',
        public string $greeting = 'Selamat Datang',
        public string $headerSub = 'Berikut ringkasan panel Anda hari ini',
    ) {}

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.panel');
    }
}
