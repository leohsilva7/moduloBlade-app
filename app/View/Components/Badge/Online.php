<?php

namespace App\View\Components\Badge;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Online extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return <<<'blade'
            <span style="padding: 2px 4px; background: lightseagreen; color: #FFF; border-radius: 4px">
                <span>Online</span>
            </span>
        blade;
    }
}
