<?php

namespace App\View\Components\Auth;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class InputIcon extends Component
{
    /**
     * Icon type (email, password, etc.)
     */
    public string $type;

    /**
     * Create a new component instance.
     */
    public function __construct(string $type)
    {
        $this->type = $type;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.auth.input-icon');
    }
}
