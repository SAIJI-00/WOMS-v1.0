<?php

namespace App\View\Components;

use App\Models\ServiceDetails;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FetchAvailableService extends Component
{
    public $availabelService;
    /**
     * Create a new component instance.
     */
    public function __construct(?int $serviceId = null)
    {
        $this->availabelService = ServiceDetails::whereNull('deleted_at');
    
        if ($serviceId !== null) {
            $this->availabelService->where('id', $serviceId);
        }
    
        $this->availabelService = $this->availabelService->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.fetch-available-service');
    }
}
