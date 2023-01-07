<?php

namespace App\View\Components\Employee;

use Illuminate\View\Component;

class EmployeeFormEducations extends Component
{
    public String $eduBackground;

    public String $institutionName;

    public String $startDate;

    public String $endDate;

    //public String $address;
    public int $id;

    public function __construct($eduBackground = '', $institutionName = '', $startDate = '', $endDate = '', $id = 0)
    {
        $this->eduBackground = $eduBackground;
        $this->institutionName = $institutionName;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->id = $id;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.employee.employee-form-educations');
    }
}
