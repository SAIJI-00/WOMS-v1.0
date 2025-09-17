<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\ServiceDetails;

class ServiceDetailFetch extends Component
{
    public $serviceDetails;

    public function __construct()
    {
        // Fetch only service details where deleted_at is null
        $this->serviceDetails = ServiceDetails::whereNull('deleted_at')->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.service-detail-fetch');
    }
}
