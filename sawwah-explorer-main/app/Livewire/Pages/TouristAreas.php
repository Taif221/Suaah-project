<?php

namespace App\Livewire\Pages;

use App\Models\Destination;
use App\Models\Trip;
use Livewire\Component;

class TouristAreas extends Component
{

    public $destinations;
    public $selectedDestinationId = null;
    public $destination;   // الكائن المحمَّل
    public $trips = [];

    public function mount()
    {
        // $this->destinations = Destination::all();
        $this->destinations = Destination::select('id','name_ar','name_en')->get();
    }

    // public function updatedSelectedDestinationId()
    // {
    //     $this->trips = Trip::where('destination_id', $this->selectedDestinationId)->get();
    // }



    public function updatedSelectedDestinationId($value)
    {
        $this->destination = Destination::with([
            'hotels:id,destination_id,name_ar,name_en,category,price_per_night,currency',
            'trips'          // محمّلة بأنواعها
        ])->find($value);
    }

    public function render()
{
    return view('livewire.pages.tourist-areas')
        ->layout('layouts.user-layout')
        ->title(__('Choose a Destination'));
}

   
}
