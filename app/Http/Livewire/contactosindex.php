<?php

namespace App\Http\Livewire;

use App\Models\Contacto;
use Livewire\Component;

class ContactosIndex extends Component
{
    public $search = '';

    public function render()
    {
        $contactos = $this->search
            ? Contacto::with('categoria')->where('nombre', 'like', '%' . $this->search . '%')->get()
            : Contacto::with('categoria')->get();

        return view('livewire.contactos-index', compact('contactos'));
    }
}