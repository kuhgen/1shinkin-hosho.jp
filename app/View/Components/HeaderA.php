<?php

namespace App\View\Components;

use Illuminate\View\Component;

class HeaderA extends Component
{
    public $text;
    public $type;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct( $text='', $type='primary')
    {
        $this->text = $text;
        $this->type = $type;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.header-a');
    }
}
