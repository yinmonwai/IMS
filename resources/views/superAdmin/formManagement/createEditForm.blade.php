@extends('layouts.adminLayout')


@section('content')
    <div class="mx-auto mb-5 p-5" style="width: 700px; margin-top:100px; border: 1px solid lightgray;">
        <h3>{{ $id == 0 ? 'Create' : 'Update' }} Application Form</h3>

        <form class="mt-5" action="{{ route('formCreateEdit') }}" method="POST">
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger">{{ $error }}</div>
            @endforeach

            @csrf
            <input type="hidden" name="form_id" value="{{ $id }}">
            <div>
                <label for="form-name-english" class="form-label">Form Name In English</label>
                <input type="text" class="form-control" id="form-name-english" name="name"
                    value="{{ $id != 0 ? $applicationType->name : '' }}">
            </div>
            <div class="mt-4">
                <label for="form-name-english" class="form-label">Form Name In Myanmar</label>
                <input type="text" class="form-control" id="form-name-english" name="nameMM"
                    value="{{ $id != 0 ? $applicationType->nameMM : '' }}">
            </div>
            <div class="mt-4">
                <label for="admin-section" class="form-label">Section</label>
                <select class="form-select" id="admin-section" name="section_id" required>
                    <option value="">Choose</option>
                    @foreach ($sections as $section)
                        @if ($id != 0)
                            <option value="{{ $section->id }}"
                                {{ $section->id == $applicationType->section_id ? 'selected' : '' }}>
                                {{ $section->SectionName }}</option>
                        @else
                            <option value="{{ $section->id }}">{{ $section->SectionName }}</option>
                        @endif
                    @endforeach
                </select>
            </div>

            <div class="mt-4">
                <label for="form-category" class="form-label">Category</label>
                <select class="form-select" id="form-category" name="category_id" required>
                    <option value="">Choose</option>
                    @foreach ($categories as $category)
                        @if ($id != 0)
                            <option value="{{ $category->id }}"
                                {{ $category->id == $applicationType->category_id ? 'selected' : '' }}>
                                {{ $category->CategoryName }}</option>
                        @else
                            <option value="{{ $category->id }}">{{ $category->CategoryName }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="mt-4">
                <label for="form-approveLetter" class="form-label">Approve Letter </label>
                <select class="form-select" id="form-approveLetter" name="approveLetter_id" required>
                    <option value="">Choose</option>
                    @foreach ($approveLetters as $approveLetter)
                        @if ($id != 0)
                            <option value="{{ $approveLetter->id }}"
                                {{ $approveLetter->id == $applicationType->approveLetter_id ? 'selected' : '' }}>
                                {{ $approveLetter->LetterNo }}</option>
                        @else
                            <option value="{{ $approveLetter->id }}">{{ $approveLetter->LetterNo }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="mt-4">
                <label for="form-fee" class="form-label">Service Fee(English)</label>
                <input type="number" class="form-control" id="form-fee" type="any" name="Fee"
                    value="{{ $id != 0 ? $applicationType->Fee : '' }}">
            </div>
            <div class="mt-4">
                <label for="form-fee-mm" class="form-label">Service Fee(Myanmar)</label>
                <input type="text" class="form-control" id="form-fee-mm" type="any" name="mmFee"
                    value="{{ $id != 0 ? $applicationType->mmFee : '' }}">
            </div>
            <div class="mt-4">
                <label for="form-late-fee" class="form-label">Penalty Fees(English)</label>
                <input type="number" class="form-control" id="form-late-fee" type="any" name="lateFee"
                    value="{{ $id != 0 ? $applicationType->lateFee : '' }}">
            </div>
            <div class="mt-4">
                <label for="form-late-fee-mm" class="form-label">Penalty Fees(Myanmar)</label>
                <input type="text" class="form-control" id="form-late-fee-mm" type="any" name="mmlateFee"
                    value="{{ $id != 0 ? $applicationType->mmlateFee : '' }}">
            </div>
            <div class="mt-4">
                <label for="form-miceApprove" class="form-label">MIC Approve form ? </label>
                <select class="form-select" id="form-miceApprove" name="isMIC" required>
                    <option value="">Choose</option>

                    <option value="1"
                        @if ($id != 0) {{ $applicationType->isMIC == 1 ? 'selected' : '' }} @endif>Yes
                    </option>
                    <option value="0"
                        @if ($id != 0) {{ $applicationType->isMIC == 0 ? 'selected' : '' }} @endif>No
                    </option>

                </select>
            </div>
            <div class="mt-4">
                <label for="form-stateRegion" class="form-label">State/Region Approve form ?</label>
                <select class="form-select" id="form-stateRegion" name="isStateRegion" required>
                    <option value="">Choose</option>

                    <option value="1"
                        @if ($id != 0) {{ $applicationType->isStateRegion == 1 ? 'selected' : '' }} @endif>
                        Yes</option>
                    <option value="0"
                        @if ($id != 0) {{ $applicationType->isStateRegion == 0 ? 'selected' : '' }} @endif>
                        No</option>

                </select>
            </div>
            <button type="submit" class="mt-5 btn btn-green">Save</button>
            <a href="{{ route('formManagement') }}" class="mt-5 btn btn-outline-danger">Back</a>

    </div>
@endsection
