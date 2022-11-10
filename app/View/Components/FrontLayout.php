<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\Auth;
class FrontLayout extends Component
{
    public $bank_code;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        if( Auth::guard('users')->check() ){
            $bank_code = Auth::guard('users')->user()->bank_code;
        }else{
            $bank_code = null;
        }
        $this->bank_code = $bank_code;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('layouts.front');
    }
}
