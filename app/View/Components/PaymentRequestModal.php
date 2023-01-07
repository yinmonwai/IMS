<?php

namespace App\View\Components;

use Illuminate\View\Component;

class PaymentRequestModal extends Component
{
    public $applicationHead;

    public function __construct($applicationHead)
    {
        $this->applicationHead = $applicationHead;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.payment-request-modal');
    }
}
