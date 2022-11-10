<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\Auth;
class FrontLayout extends Component
{
    public $user_id;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        if( Auth::guard('users')->check() ){
            $userId = Auth::guard('users')->user()->user_id;
        }else{
            $userId = null;
        }
        $this->user_id = $userId;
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
