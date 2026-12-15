<?php

namespace App\Livewire\Responder;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Responder Dashboard — EWER System')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.responder.dashboard')->layout('components.layouts.app');
    }
}