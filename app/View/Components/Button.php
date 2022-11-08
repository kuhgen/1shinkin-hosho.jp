<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Button extends Component
{
    public $buttonType;
    public $text;
    public $after;
    public $element;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($element = 'anchor', $buttonType = 'primary', $text = '')
    {
        $this->buttonType = $buttonType;
        $this->text = $text;
        $this->element = $element;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.button');
    }
}
