<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Card extends Component
{
    public $type;
    public $element;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($type = 'primary', $element = 'div')
    {
        $this->type = $type;
        $this->element = $element;
        
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.card');
    }
}
