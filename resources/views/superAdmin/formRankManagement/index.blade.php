@extends('layouts.adminLayout')


@section('content')
    <div class="mx-auto d-flex justify-content-between" style="width: 95%; margin-top:100px;">
        <h3>Form Rank List</h3>
        <a href="{{ route('formRankManagementCreate', 0) }}" class="btn btn-green">Add New</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show w-100 my-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="mx-auto my-5" style=" overflow-x: scroll;">
        <table class="table  table-bordered table-responsive display" id="formRankTable">
            <thead style="background-color: lightgray;">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Rank</th>
                    <th scope="col">Form</th>
                    <th scope="col">Section</th>
                    <th scope="col">Permit Type</th>
                    <th scope="col">Assign</th>
                    <th scope="col">Approve</th>
                    <th scope="col">Reject</th>
                    <th scope="col">Sendback</th>
                    <th scope="col">Turn Down</th>
                    <th scope="col">Submit</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($formRankManagement as $result)
                    <tr>
                        <td class="text-wrap">{{ $loop->index + 1 }}</td>
                        <td class="text-wrap">{{ $result->rank ? $result->rank->RankName : '-' }}</td>
                        <td class="text-wrap">{{ $result->applicationType ? $result->applicationType->formNo : '-' }}</td>
                        <td class="text-wrap">{{ $result->section ? $result->section->SectionName : '-' }}</td>
                        <td class="text-wrap">{{ $result->permitEndorsementType ? $result->permitEndorsementType->nameENG : '-' }}</td>
                        <td class="text-wrap">{!! $result->is_assign ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>' !!}</td>
                        <td class="text-wrap">{!! $result->is_approve ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>' !!}</td>
                        <td class="text-wrap">{!! $result->is_reject ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>' !!}</td>
                        <td class="text-wrap">{!! $result->is_sendback ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>' !!}</td>
                        <td class="text-wrap">{!! $result->is_turndown ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>' !!}</td>
                        <td class="text-wrap">{!! $result->is_submit ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>' !!}</td>
                        <td class="text-wrap">
                            <a href="{{ route('formRankManagementCreate', $result->id) }}"
                                class="btn btn-green btn-sm">Edit</a>
                            <a href="{{ route('formRankManagementDelete', $result->id) }}" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure to delete?');">Delete</a>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>
@endsection

@section('scriptsAdmin')
    <script>
        $(document).ready(function() {
            $('#formRankTable').DataTable({});
        });
    </script>
@endsection
