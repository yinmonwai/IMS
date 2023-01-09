{{-- Fake Data For Design Delete after backend complete --}}
@php
    $fakeData = [
        [
            'id' => '1',
            'description' => 'Two-Pin',
            'HSCode' => '0101',
            'Unit' => 'Pes',
            'Unit Price' => 100,
            'unitPriceCurrencyID' => '1',
            'qty' => 50,
            'total' => 5000,
            'totalCurrencyID' => '1',
            'type' => '1',
            'Imported Type' => '0',
        ],
        [
            'id' => '2',
            'description' => 'New-Item',
            'HSCode' => '1001',
            'Unit' => 'Pes',
            'Unit Price' => 50,
            'unitPriceCurrencyID' => '0',
            'qty' => 20,
            'total' => 2000,
            'totalCurrencyID' => '0',
            'type' => '0',
            'Imported Type' => '1',
        ],
    ];
    
@endphp


@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <div style="width: 98%; max-width:1800px; padding-bottom:100px;" class="mx-auto">
        {{-- Header --}}
        <div id="headers-section">
            <h4 class="text-secondary"><span class="eng">Machinery Proposal</span><span
                    class="mm">စက်ယန္တရားအဆိုပြုချက်</span></h4>
            <p class="mt-5">To : <strong> Chairman<br /> &nbsp; &nbsp; &nbsp; Myanmar Investment Commission </strong></p>
            <p class="mt-4 fst-italic">We hereby apply for a work permit for foregin employee(s)under Section 51 of the
                Myanmar Investment Law and Myanmar Investment Rule 206 and/or notify of foregin employee(s) to the Myanmar
                Investment Comission(MIC):</p>
        </div>

        {{-- Buttons --}}
        <div id="buttons-section" class="mt-5 d-flex mx-auto justify-content-end">
            <div class="me-3 d-inline">
                <a href="" class="btn btn-green">Save</a>
            </div>
            <button type="button" data-bs-toggle="modal" data-bs-target="#add-modal"
                class="btn btn-outline-green">Add</button>
            {{-- Add Model --}}
            <x-machinery.machinery-proposal.add-edit-modal actionURL="" id="add-modal" />
        </div>

        {{-- Table --}}
        <div id="data-table-section" class="mx-auto my-5">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col" style="width: 10%;"><span class="eng">No.</span><span
                                class="mm">စဥ◌်</span></th>
                        <th scope="col" style="width: 30%;"><span class="eng">Description</span><span
                                class="mm">ဖော်ပြချက်</span></th>
                        <th scope="col" style="width: 10%;">HS Code</th>
                        <th scope="col" style="width: 10%;"><span class="eng">Unit</span><span
                                class="mm">ယူနစ်</span></th>
                        <th scope="col" style="width: 10%;"><span class="eng">Unit Price</span><span
                                class="mm">တစ်ခုချင်းစျေးနှုန်း</span></th>
                        <th scope="col" style="width: 10%;"><span class="eng">Qty</span><span
                                class="mm">ပမာဏ</span></th>
                        <th scope="col" style="width: 20%;"><span class="eng">Total</span><span
                                class="mm">စုစုပေါင်း</span></th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($fakeData as $key => $data)
                        {{-- Edit Modal --}}
                        {{-- Add dynamic data to edit modal attributes so you don't have to use AJAX request for updating --}}
                        {{-- Add Edit Url in 'actionURL' attribute --}}
                        {{-- Add data id in "id" attribute from the Database (NOTE :: id must be unique for each modal to open) --}}
                        {{-- Add the rest of the values from the database also --}}
                        <x-machinery.machinery-proposal.add-edit-modal actionURL="" id="edit-modal-{{ $data['id'] }}"
                            :isEdit="true" :descriptionValue="$data['description']" :hsCodeValue="$data['HSCode']" :unitValue="$data['Unit']" :qtyValue="$data['qty']"
                            :totalValue="$data['total']" :totalCurrencyID="$data['totalCurrencyID']" :unitPriceValue="$data['Unit Price']" :unitPriceCurrencyID="$data['unitPriceCurrencyID']" :typeValue="$data['type']"
                            :importedTypeValue="$data['Imported Type']" />
                        {{-- Data to show in Table  --}}
                        <tr style="vertical-align: middle;">
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $data['description'] }}</td>
                            <td>{{ $data['HSCode'] }}</td>
                            <td>{{ $data['Unit'] }}</td>
                            <td>{{ $data['Unit Price'] }} @if ($data['unitPriceCurrencyID'] === '0')
                                    USD
                                @else
                                    MMK
                                @endif
                            </td>
                            <td>{{ $data['qty'] }}</td>
                            <td>{{ $data['total'] }} @if ($data['totalCurrencyID'] === '0')
                                    USD
                                @else
                                    MMK
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-green rounded-pill action-button" type="button" id="btn_"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="btn_">
                                    <li><button type="button" data-bs-toggle="modal"
                                            data-bs-target="#edit-modal-{{ $data['id'] }}" data
                                            class="dropdown-item">Edit</button></li>
                                    <li>
                                        <form action="" method="post" class="dropdown-item">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-0 text-danger"
                                                style="border:none;background:transparent;"
                                                onclick="return confirm('Are you sure to delete?');">Delete</button>
                                        </form>
                                    </li>
                                </ul>
                            </td>
                        </tr>
                    @endforeach



                </tbody>
            </table>
        </div>
    </div>
@endsection
