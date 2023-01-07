<?php

namespace App\View\Components\Machinery\MachineryProposal;

use Illuminate\View\Component;

class AddEditModal extends Component
{
    public String $actionURL;

    public bool $isEdit;

    public String $id;

    public String $descriptionValue;

    public String $hsCodeValue;

    public String $unitValue;

    public Int $qtyValue;

    public Int $totalValue;

    public String $totalCurrencyID;

    public Int $unitPriceValue;

    public String $unitPriceCurrencyID;

    public String $typeValue;

    public String $importedTypeValue;

    public function __construct($actionURL, $isEdit, $id, $descriptionValue = '', $hsCodeValue = '', $unitValue = '', $qtyValue = 0, $totalValue = 0, $totalCurrencyID = '', $unitPriceValue = 0, $unitPriceCurrencyID = '', $typeValue = '', $importedTypeValue = '')
    {
        $this->actionURL = $actionURL;
        $this->isEdit = $isEdit;
        $this->id = $id;
        $this->descriptionValue = $descriptionValue;
        $this->hsCodeValue = $hsCodeValue;
        $this->unitValue = $unitValue;
        $this->qtyValue = $qtyValue;
        $this->totalValue = $totalValue;
        $this->totalCurrencyID = $totalCurrencyID;
        $this->unitPriceValue = $unitPriceValue;
        $this->unitPriceCurrencyID = $unitPriceCurrencyID;
        $this->typeValue = $typeValue;
        $this->importedTypeValue = $importedTypeValue;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.machinery.machinery-proposal.add-edit-modal');
    }
}
