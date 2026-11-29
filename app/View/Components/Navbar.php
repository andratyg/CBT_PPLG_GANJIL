<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Navbar extends Component
{
    public string $active;
    public string $variant;

    /**
     * Create a new component instance.
     */
    public function __construct(string $active = 'home', string $variant = 'default')
    {
        $this->active = $active;
        $this->variant = $variant;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.navbar');
    }
}
