@extends('layouts.adminLayout')


@section('content')
    <div class="mx-auto d-flex justify-content-between" style="width: 95%; margin-top:100px;">
        <h3>Form List</h3>
        <a href="{{ route('formManagementCreate', 0) }}" class="btn btn-green">Add New</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show w-100 my-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="mx-auto my-5" style=" overflow-x: scroll;">
        <table class="table  table-bordered table-responsive display" id="formTable">
            <thead style="background-color: lightgray;">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Form No</th>
                    <th scope="col">Name (In English)</th>
                    <th scope="col">Name (In Myanmar)</th>
                    <th scope="col">Section</th>
                    <th scope="col">Category</th>
                    <th scope="col">Approve Letter </th>
                    <th scope="col">Service Fees </th>
                    <th scope="col">Penalty Fees </th>
                    <th scope="col">isMIC </th>
                    <th scope="col">isState/Region </th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($applicationType as $result)
                    <tr>
                        <td class="text-wrap">{{ $i++ }}</td>
                        <td class="text-wrap">{{ $result->formNo }}</td>
                        <td class="text-wrap">{{ $result->name }}</td>
                        <td class="text-wrap">{{ $result->nameMM }}</td>
                        <td class="text-wrap">{{ $result->section->SectionName }}</td>
                        <td class="text-wrap">{{ $result->category->CategoryName }}</td>
                        <td class="text-wrap">{{ $result->approve_letter_no->LetterNo }}</td>
                        <td class="text-wrap">{{ $result->Fee }}</td>
                        <td class="text-wrap">{{ $result->lateFee }}</td>
                        <td class="text-wrap">{{ $result->isMIC }}</td>
                        <td class="text-wrap">{{ $result->isStateRegion }}</td>
                        <td class="text-wrap">
                            <a href="{{ route('formManagementCreate', $result->id) }}"
                                class="btn btn-green btn-sm">Edit</a>
                            <a href="{{ route('formManagementDelete', $result->id) }}" class="btn btn-danger btn-sm"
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
            $('#formTable').DataTable({});
        });
    </script>
@endsection
