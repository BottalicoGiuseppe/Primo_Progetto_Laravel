<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Card extends Component
{
    public $hero;

    public function __construct($hero)
    {
        $this->hero = $hero;
    }

    public function render()
    {
        return view('components.card');
    }
}
