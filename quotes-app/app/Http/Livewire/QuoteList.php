<?php

namespace App\Http\Livewire;

use App\Models\Quote;
use Livewire\Component;

class QuoteList extends Component
{
    public $quotes = [];

    public function mount()
    {
        $this->fetchQuotes();
    }

    public function fetchQuotes()
    {
        $this->quotes = Quote::orderBy('created_at', 'desc')->get();
    }

    public function render()
    {
        return view('livewire.quote-list');
    }
}
