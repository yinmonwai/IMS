<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="{{ $id }}" tabindex="-1" aria-hidden="true">
    <form action="{{ $actionURL }}" method="POST">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">
                        @if ($isEdit)
                            Edit
                        @else
                            Add
                        @endif Proposal
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- Description --}}
                    <div>
                        <label>Description</label>
                        <textarea class="form-control" name="" required>{{ $descriptionValue }}</textarea>
                    </div>

                    {{-- Unit Price and currency --}}
                    <div class="mt-3">
                        <label>Unit Price</label>
                        <div class="d-flex align-items-center">
                            <input type="number" class="form-control" style="width: 70%;" value="{{ $unitPriceValue }}"
                                required>
                            <select class="form-control text-center ms-3" name="" style="width: 20%;" required>
                                <option value="0" @if ($unitPriceCurrencyID === '0') selected @endif>USD</option>
                                <option value="1" @if ($unitPriceCurrencyID === '1') selected @endif>MMK</option>
                            </select>
                        </div>
                    </div>

                    {{-- Total and currency --}}
                    <div class="mt-3">
                        <label>Total</label>
                        <div class="d-flex align-items-center">
                            <input type="number" class="form-control" style="width: 70%;" value="{{ $totalValue }}"
                                required>
                            <select class="form-control text-center ms-3" name="" style="width: 20%;" required>
                                <option value="0" @if ($totalCurrencyID === '0') selected @endif>USD</option>
                                <option value="1" @if ($totalCurrencyID === '1') selected @endif>MMK</option>
                            </select>
                        </div>
                    </div>

                    {{-- HS Code and Unit --}}
                    <div class="row mt-3">
                        <div class="col">
                            <label>HSCode</label>
                            <select name="" class="form-control" required>
                                <option value="">Choose</option>
                                <option value="0101" @if ($hsCodeValue === '0101') selected @endif>0101</option>
                                <option value="1001" @if ($hsCodeValue === '1001') selected @endif>1001</option>
                            </select>
                        </div>

                        <div class="col">
                            <label>Unit</label>
                            <input type="text" class="form-control" value="{{ $unitValue }}" required>
                        </div>
                    </div>

                    {{-- QTY and Type --}}
                    <div class="row mt-3">
                        <div class="col">
                            <label>Qty</label>
                            <input class="form-control" type="number" value="{{ $qtyValue }}" required>
                        </div>

                        <div class="col">
                            <label>Type</label>
                            <select class="form-control" name="" required>
                                <option value="">Choose</option>
                                <option value="0" @if ($typeValue === '0') selected @endif>Foregin
                                </option>
                                <option value="1" @if ($typeValue === '1') selected @endif>Local</option>
                            </select>
                        </div>
                    </div>

                    {{-- Imported Type --}}
                    <div class="mt-3">
                        <label>Imported Type</label>
                        <select class="form-control" name="" required>
                            <option value="">Choose</option>
                            <option value="0" @if ($importedTypeValue === '0') selected @endif>Tax</option>
                            <option value="1" @if ($importedTypeValue === '1') selected @endif>Free</option>
                        </select>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-green">
                        @if ($isEdit)
                            Update
                        @else
                            Add
                        @endif
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
