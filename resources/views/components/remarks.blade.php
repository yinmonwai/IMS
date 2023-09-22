@foreach ($remarks as $remark)
    <hr>
    <div class="row">
        <div class="col-md-3">
            <label>Case Officer Name:</label>
        </div>
        <div class="col-md-6">
            {{ $remark->caseOfficer_name?->UserName }}
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-md-3">
            <label>Section :</label>
        </div>
        <div class="col-md-6">

            <span
                class="badge @if ($remark->submitted_section_id == 2) bg-light text-dark
											@elseif($remark->submitted_section_id == 3) bg-primary
											@elseif($remark->submitted_section_id == 4) bg-info text-dark
											@else bg-secondary text-light @endif  ">
                {{ $remark->section?->SectionName }}
            </span>

        </div>
    </div>
    <div class="row mt-2">
        <div class="col-md-3">
            <label>Status:</label>
        </div>
        <div class="col-md-6">
            @if ($remark->status == 1)
                <span class="badge bg-success">Approve</span>
            @elseif ($remark->status == 0)
                <span class="badge bg-warning">Send Back</span>
            @else
                <span class="badge bg-danger">Reject</span>
            @endif
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-md-3">
            <label>Remark:</label>
        </div>
        <div class="col-md-6 overflow-auto">
            {{ $remark->remark }}
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-10">
            <small style="color: blue;">Submitted Date :
                {{ Carbon\Carbon::parse($remark->created_at)->format('d M Y H:i:s') }}</small>
        </div>
    </div>
@endforeach
