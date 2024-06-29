<?php

namespace App\View\Components\Employee;

use Illuminate\View\Component;

class EmployeeFormUploadedAttachments extends Component
{
    public string $form12aAttachLink;

    public String $passportCopyAttachLink;

    public String $degreeCertificateAttachLink;

    public String $notryAttachLink;

    public String $labourPhotoAttachLink;

    public String $companyAgreementAttachLink;

    public String $pledgeAllegianceAttachLink;

    public string $taxReturnAttachLink;

    public string $cvFormAttachLink;

    public string $receiptFormAttachLink;

    public function __construct($form12aAttachLink, $passportCopyAttachLink, $degreeCertificateAttachLink, $notryAttachLink, $labourPhotoAttachLink, $companyAgreementAttachLink, $pledgeAllegianceAttachLink, $taxReturnAttachLink, $cvFormAttachLink, $receiptFormAttachLink)
    {
        $this->passportCopyAttachLink = $passportCopyAttachLink;
        $this->degreeCertificateAttachLink = $degreeCertificateAttachLink;
        $this->notryAttachLink = $notryAttachLink;
        $this->labourPhotoAttachLink = $labourPhotoAttachLink;
        $this->companyAgreementAttachLink = $companyAgreementAttachLink;
        $this->pledgeAllegianceAttachLink = $pledgeAllegianceAttachLink;
        $this->taxReturnAttachLink = $taxReturnAttachLink;
        $this->cvFormAttachLink = $cvFormAttachLink;
        $this->receiptFormAttachLink = $receiptFormAttachLink;
        $this->form12aAttachLink = $form12aAttachLink;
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
