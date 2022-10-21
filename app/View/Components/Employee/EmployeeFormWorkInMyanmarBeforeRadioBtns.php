<?php

namespace App\View\Components\Employee;

use Illuminate\View\Component;

class EmployeeFormWorkInMyanmarBeforeRadioBtns extends Component
{
    public String $workInMyanmar; // "1" or "0"
    public bool $isEdit;

    public function __construct($workInMyanmar, $isEdit)
    {
        $this->workInMyanmar = $workInMyanmar;
        $this->isEdit = $isEdit;
    }


    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.employee.employee-form-work-in-myanmar-before-radio-btns');
    }
}
