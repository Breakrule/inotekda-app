<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class OptimizedImage extends Component
{
    public string $src;
    public string $alt;
    public string $class;
    public bool $lazy;

    /**
     * Create a new component instance.
     */
    public function __construct(string $src, string $alt = '', string $class = '', bool $lazy = false)
    {
        $this->src = $src;
        $this->alt = $alt;
        $this->class = $class;
        $this->lazy = $lazy;
    }

    /**
     * Get the WebP version of the image path.
     */
    public function getWebpPath(): string
    {
        $pathInfo = pathinfo($this->src);
        return $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '.webp';
    }

    /**
     * Check if WebP version exists.
     */
    public function webpExists(): bool
    {
        $webpPath = public_path($this->getWebpPath());
        return file_exists($webpPath);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.optimized-image');
    }
}
