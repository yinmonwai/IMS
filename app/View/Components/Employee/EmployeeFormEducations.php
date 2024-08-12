<?php

namespace App\View\Components\Employee;

use App\Models\EducationBackground;
use Illuminate\View\Component;

class EmployeeFormEducations extends Component
{
    public String $edubg;
    public string $degreeName;
    public string $major;
    public ?string $certificateNo;
    public String $institutionName;
    public String $startDate;
    public String $endDate;
    public string $certificateNum;
    public int $id;

    public function __construct(
        $edubg = '',
        $degreeName = '',
        $major = '',
        $certificateNo = '',
        $institutionName = '',
        $startDate = '',
        $endDate = '',
        $certificateNum = '',
        $id = 0)
    {
        $this->edubg = $edubg;
        $this->degreeName = $degreeName;
        $this->major = $major;
        $this->certificateNo =  $certificateNo ?? '';
        $this->institutionName = $institutionName;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->id = $id;
        $this->certificateNum = $certificateNum;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $edubackgrounds = EducationBackground::all();
        return view('components.employee.employee-form-educations', [
            'edubackgrounds' => $edubackgrounds,
        ]);
    }
}
