<?php

declare(strict_types=1);

namespace App\Livewire\Settings;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Apariencia')]
class Appearance extends Component
{
    public function render(): View
    {
        return view('livewire.settings.appearance');
    }
}
