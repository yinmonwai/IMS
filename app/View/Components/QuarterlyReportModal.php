<?php

namespace App\View\Components;

use Illuminate\View\Component;

class QuarterlyReportModal extends Component
{
    public $quarterly;

    public function __construct($quarterly)
    {
        $this->quarterly = $quarterly;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.quarterly-report-modal');
    }
}
