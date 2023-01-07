<?php

namespace App\View\Components\Employee;

use Illuminate\View\Component;

class EmployeeFormInputField extends Component
{
    public String $labelEng;

    public String $labelMM;

    public String $name;

    public String $type;

    public String $value;

    public String $id;

    public String|null $accept; // only for type=file fields

    public bool $required;

    public function __construct($labelEng, $labelMM, $name, $type, $value = '', $id = '', $accept = null, $required = true)
    {
        $this->labelEng = $labelEng;
        $this->labelMM = $labelMM;
        $this->name = $name;
        $this->type = $type;
        $this->value = $value;
        $this->id = $id;
        $this->accept = $accept;
        $this->required = $required;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.employee.employee-form-input-field');
    }
}
