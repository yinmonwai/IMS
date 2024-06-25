@extends('layouts.adminLayout')


@section('content')
    <div class="mx-auto mb-5 p-5" style="width: 700px; margin-top:100px; border: 1px solid lightgray;">
        <h3>{{ $id == 0 ? 'Create' : 'Update' }} Form Rank Management</h3>

        <form class="mt-5" action="{{route('formRankCreateEdit')}}" method="POST">
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger">{{ $error }}</div>
            @endforeach

            @csrf
            <input type="hidden" name="form_rank_id" value="{{ $id }}">
            <div>
                <label for="rank_id" class="form-label">Select Rank</label>
                <select class="form-select" id="rank_id" name="rank_id">
                    <option value="0">Select Rank</option>
                    @foreach ($ranks as $rank)
                        @if ($id != 0)
                            <option value="{{ $rank->id }}"
                                {{ $rank->id == $form_rank_management->rank_id ? 'selected' : '' }}>
                                {{ $rank->RankName }}</option>
                        @else
                            <option value="{{$rank->id}}">{{$rank->RankName}}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="mt-4">
                <label for="admin-section" class="form-label">Section</label>
                <select class="form-select" id="admin-section" name="section_id" required>
                    <option value="">Choose</option>
                    @foreach ($sections as $section)
                        @if ($id != 0)
                            <option value="{{ $section->id }}"
                                {{ $section->id == $form_rank_management->section_id ? 'selected' : '' }}>
                                {{ $section->SectionName }}</option>
                        @else
                            <option value="{{ $section->id }}">{{ $section->SectionName }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="mt-4">
                <label for="application_type_id" class="form-label">Select Form</label>
                <select class="form-select" id="application_type_id" name="application_type_id">
                    <option value="0">Select Form</option>
                    @foreach ($application_types as $application_type)
                        @if ($id != 0)
                            <option value="{{ $application_type->id }}"
                                {{ $application_type->id == $form_rank_management->application_type_id ? 'selected' : '' }}>
                                {{ $application_type->formNo }}</option>
                        @else
                            <option value="{{$application_type->id}}">{{$application_type->formNo}}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="mt-4">
                <label for="permit_endorsement_type_id" class="form-label">Select Permit Endorsement Type</label>
                <select class="form-select" id="permit_endorsement_type_id" name="permit_endorsement_type_id">
                    <option value="0">Select Permit Endorsement Type</option>
                    @foreach ($permit_endorsement_types as $permit)
                        @if ($id != 0)
                            <option value="{{ $permit->id }}"
                                {{ $permit->id == $form_rank_management->permit_endorsement_type_id ? 'selected' : '' }}>
                                {{ $permit->nameENG }}</option>
                        @else
                            <option value="{{$permit->id}}">{{$permit->nameENG}}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="mt-4">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="is_approve" id="is_approve" @if($form_rank_management?->is_approve) checked @endif>
                    <label for="" class="form-check-label">Approve</label>
                </div>

                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="is_reject" id="is_reject" @if($form_rank_management?->is_reject) checked @endif>
                    <label for="" class="form-check-label">Reject</label>
                </div>

                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="is_sendback" id="is_sendback" @if($form_rank_management?->is_sendback) checked @endif>
                    <label for="" class="form-check-label">Send Back</label>
                </div>

                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="is_turndown" id="is_turndown" @if($form_rank_management?->is_turndown) checked @endif>
                    <label for="" class="form-check-label">Turn Down</label>
                </div>

                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="is_submit" id="is_submit" @if($form_rank_management?->is_submit) checked @endif>
                    <label for="" class="form-check-label">Submit</label>
                </div>

                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="is_assign" id="is_assign" @if($form_rank_management?->is_assign) checked @endif>
                    <label for="" class="form-check-label">Assign</label>
                </div>
            </div>
            {{-- <div class="mt-4">
                <label for="form-name-english" class="form-label">Form Name In Myanmar</label>
                <input type="text" class="form-control" id="form-name-english" name="nameMM"
                    value="{{ $id != 0 ? $form_rank_management->nameMM : '' }}">
            </div> --}}
            <button type="submit" class="mt-3 btn btn-green">Save</button>
            <a href="{{ route('formRankManagement') }}" class="mt-3 btn btn-outline-danger">Back</a>
        </form>
    </div>
@endsection
