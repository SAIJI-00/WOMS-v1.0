<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\User;

class PersonnelFetch extends Component
{
    public $userPersonnel;
    /**
     * Create a new component instance.
     */
    public function __construct(?int $personnelId = null)
    {
        $this->userPersonnel = User::whereNull('deleted_at')
            ->where('user_type', '=', 'personnel')
            ->where('status', '=', 'accept');
    
        if ($personnelId !== null) {
            $this->userPersonnel->where('id', $personnelId);
        }
    
        $this->userPersonnel = $this->userPersonnel->get();
    }
    

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.personnel-fetch');
    }
}
