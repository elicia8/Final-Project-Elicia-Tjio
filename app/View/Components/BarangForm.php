<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BarangForm extends Component
{
    /**
     * Create a new component instance.
     */
    public $barang;
    public $action;
    public $method;
    public function __construct($barang, $action, $method)
    {
        $this->barang = $barang;
        $this->action = $action;
        $this->method = $method;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.barang-form');
    }
}
