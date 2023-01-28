@extends('layouts.adminLayout')


@section('content')
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
        integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    <div class="container" style="margin-top: 100px;">
        <div class="mx-auto d-flex justify-content-between" style="width: 95%; margin-top:100px;">
            <h3>Rank List Detail</h3>
            <a href="" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#rankModal"
                style="font-weight: lighter; font-size: 15px;">Edit</a>
        </div>

        <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="rankModal" tabindex="-1" role="dialog" aria-labelledby="rankModal" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Rank List</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('rankCheck') }}" method="POST">
                            @csrf
                            <table class="table">
                                <thead class=" text-center">
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">Role Name</th>
                                        <th scope="col">Case Assignment Officer</th>
                                        <th scope="col">Case Officer</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $i = 1;
                                    @endphp
                                    @foreach ($ranks as $r)
                                        <tr>
                                            <td scope="row">{{ $i++ }}</td>
                                            <td>{{ $r->RankName }}</td>
                                            <td class=" text-center">
                                                <input type="checkbox" name="caseAssign[]" value="{{ $r->id }}"
                                                    {{ $r->IsCaseAssignmentOfficer == 1 ? 'checked' : '' }}>
                                            </td>
                                            <td class=" text-center">
                                                <input type="checkbox" name="caseOfficer[]" value="{{ $r->id }}"
                                                    {{ $r->IsCaseOfficer == 1 ? 'checked' : '' }}>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="mx-auto mt-4" style="width: 95%;">
            <table class="table text-center">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Role Name</th>
                        <th scope="col">Case Assignment Officer</th>
                        <th scope="col">Case Officer</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $i = 1;
                    @endphp
                    @foreach ($ranks as $r)
                        <tr>
                            <td scope="row">{{ $i++ }}</td>
                            <td>{{ $r->RankName }}</td>
                            <td>
                                <span class="{{ $r->IsCaseAssignmentOfficer == 1 ? 'text-success' : 'text-danger' }}">
                                    <i
                                        class="{{ $r->IsCaseAssignmentOfficer == 1 ? 'fas fa-check' : 'fas fa-times' }}"></i>
                                </span>
                            </td>
                            <td>
                                <span class="{{ $r->IsCaseOfficer == 1 ? 'text-success' : 'text-danger' }}">
                                    <i class="{{ $r->IsCaseOfficer == 1 ? 'fas fa-check' : 'fas fa-times' }}"></i>
                                </span>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
