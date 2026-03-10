<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class FlashMessage extends Component
{
    public bool $show = false;

    public string $message = '';

    public function render()
    {
        return view('livewire.flash-message');
    }

    #[On('task-saved')]
    public function showMessage(string $message)
    {
        $this->message = $message;
        $this->show = true;
    }
}
