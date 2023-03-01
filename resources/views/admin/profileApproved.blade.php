@extends('layouts.adminLayout')

@section('content')
    <div>
        <div class="btnGp d-flex justify-content-between">
            <h3>Approved Profile</h1>
            <a href="/showApplication/9" class="btn btn-primary px-3">Back</a>
        </div>
        
        <div class="approved_profile_table mt-4">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr class="text-center">
                        <th>No</th>
                        <th>Company Name</th>
                        <th>Apply Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @php $i = 1; @endphp
                    @foreach ($profileAps as $paps)
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $paps->CompanyName }}</td>
                            <td>{{ \Carbon\Carbon::parse($paps->updated_at)->format('d-m-Y') }}</td>
                            <td>
                                <a href="{{ route('showonlyprofileApproved', $paps->id) }}" class="btn btn-sm btn-success">Show</a>
                            </td>
                        </tr>
                    @endforeach 
                </tbody>
            </table>
            <div class="d-flex justify-content-center">
                {{-- <p>{{ $profileAps->getTotal() }}</p> --}}
                <p>{{ $profileAps->links('pagination::bootstrap-4') }}</p>
            </div>
        </div>
    </div>
@endsection