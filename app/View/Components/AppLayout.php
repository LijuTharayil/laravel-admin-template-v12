<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    public $prefix;
    public $guard;
    public $logoutRoute;
    public $header;

    public function __construct($prefix = '', $guard = 'web', $logoutRoute = 'logout', $header = 'Dashboard')
    {
        $this->prefix = $prefix;
        $this->guard = $guard;
        $this->logoutRoute = $logoutRoute;
        $this->header = $header;
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.app');
    }
}
