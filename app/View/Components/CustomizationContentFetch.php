<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Customization;

class CustomizationContentFetch extends Component
{
    public $category;
    public $contents;

    /**
     * Create a new component instance.
     *
     * @param string $category
     * @return void
     */
    public function __construct($category)
    {
        $this->category = $category;

        // Fetch content related to the selected category
        $this->contents = Customization::where('category', $this->category)
                                        ->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.customization-content-fetch');
    }
}