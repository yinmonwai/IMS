<?php

namespace App\Traits;

use App\Models\QtyAmend;

trait HasAmends
{
    public function qty_amends()
    {
        return $this->morphMany(QtyAmend::class, 'item')->orderBy('time');
    }

    public function qty_amends_desc()
    {
        return $this->morphMany(QtyAmend::class, 'item')->orderByDesc('time');
    }

    public function getProposalQtyAttribute() {
        return $this->is_proposal ? $this->Qty : null;
    }

    public function getProposalPriceAttribute() {
        return ($this->is_proposal ? $this->UnitPrice : null) / $this->rate;
    }

    public function getProposalTotalAttribute()
    {
        // return $this->TotalPrice;
        return $this->proposal_qty * $this->proposal_price;
    }

    public function getQtyAmendsKeyedAttribute()
    {
        return $this->qty_amends->keyBy('time');
    }

    public function getAmendQtyAttribute()
    {
        return $this->qty_amends()->sum('qty') + $this->Qty;
    }

    public function getIsProposalAttribute() {
        return $this->apply_times == 0;
    }

    public function getIsAmendedAttribute() {
        return $this->apply_times > 0 || $this->qty_amends()->count();
    }

    public function getRateAttribute() {
        return $this->currency_id != 1 ? $this->ExchangeRate : 1;
    }

    public function getAmendPriceAttribute()
    {
        return ($this->qty_amends_desc()->first()?->price ?? $this->UnitPrice) / $this->rate;
    }

    public function getAmendTotalAttribute()
    {
        return $this->amend_price * $this->amend_qty;
    }

    public function getBalanceQtyAttribute()
    {
        return $this->amend_qty - $this->ImportQty;
    }

    public function getBalanceTotalAttribute()
    {
        return $this->amend_total - $this->ImportAmount;
    }
}
