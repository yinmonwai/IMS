<?php

namespace App\View\Components;

use Illuminate\View\Component;

class LocalAppointedLabourListModal extends Component
{
    public $proposalLocalAppointed;

    public function __construct($proposalLocalAppointed)
    {
        $this->proposalLocalAppointed = $proposalLocalAppointed;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.local-appointed-labour-list-modal');
    }
}
