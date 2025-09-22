<?php

namespace Larukit\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Button extends Component
{
    public string $uuid;
    
    // Core properties
    public ?string $id;
    public ?string $label;
    public ?string $icon;
    public ?string $iconRight;
    public ?string $spinner;
    public ?string $variant;
    public ?string $size;
    public bool $outline;

    // Boolean flags
    public bool $responsive;

    // Badge
    public ?string $badge;
    public ?string $badgeClasses;

    public function __construct(
        ?string $id = null,
        ?string $label = null,
        ?string $icon = null,
        ?string $iconRight = null,
        ?string $spinner = null,
        ?string $variant = 'primary',
        ?string $size = 'base',
        bool $outline = false,
        bool $responsive = false,
        ?string $badge = null,
        ?string $badgeClasses = null
    ) {
        $this->id = $id;
        $this->label = $label;
        $this->icon = $icon;
        $this->iconRight = $iconRight;
        $this->spinner = $spinner;
        $this->variant = $variant;
        $this->size = $size;
        $this->outline = $outline;
        $this->responsive = $responsive;
        $this->badge = $badge;
        $this->badgeClasses = $badgeClasses;
        
        // Generate unique ID
        $this->uuid = 'larukit-' . uniqid() . ($id ? "-{$id}" : '');
    }

    public function spinnerTarget(): ?string
    {
        if ($this->spinner === '1' || $this->spinner === true) {
            return $this->attributes->whereStartsWith('wire:target')->first() ?? 'submit';
        }
        
        return $this->spinner;
    }

    public function render()
    {
        return $this->view('larukit::components.button');
    }
}
