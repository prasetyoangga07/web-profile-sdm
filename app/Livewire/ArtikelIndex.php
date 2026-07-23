<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Artikel;

class ArtikelIndex extends Component
{
    public function render()
    {
         $artikels = Artikel::latest()->get();
        return view('livewire.artikel-index', compact('artikels'))
            ->layout('layouts.app');
    }
}
