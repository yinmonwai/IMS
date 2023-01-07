<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'status_id', 'InvoiceNo', 'InvoiceDate', 'Amount', 'Shipment', 'PortOfLoading', 'CountryOfOrigin', 'PortOfDestination', 'ModeOfTransport', 'TermOfPayment', 'Buyer', 'Seller', 'InvoiceAttach', 'InvoiceFileSize', 'SaleContractAttach', 'SaleContractFileSize'];
}
