<?php

namespace App\View\Components\Employee;

use Illuminate\View\Component;

class EmployeeFormUploadedAttachments extends Component
{
    public String $passportCopyAttachLink;

    public String $degreeCertificateAttachLink;

    public String $notryAttachLink;

    public String $labourPhotoAttachLink;

    public ?String $companyAgreementAttachLink;

    public String $pledgeAllegianceAttachLink;

    public function __construct($passportCopyAttachLink, $degreeCertificateAttachLink, $notryAttachLink, $labourPhotoAttachLink, $companyAgreementAttachLink, $pledgeAllegianceAttachLink)
    {
        $this->passportCopyAttachLink = $passportCopyAttachLink;
        $this->degreeCertificateAttachLink = $degreeCertificateAttachLink;
        $this->notryAttachLink = $notryAttachLink;
        $this->labourPhotoAttachLink = $labourPhotoAttachLink;
        $this->companyAgreementAttachLink = $companyAgreementAttachLink;
        $this->pledgeAllegianceAttachLink = $pledgeAllegianceAttachLink;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.employee.employee-form-uploaded-attachments');
    }
}
