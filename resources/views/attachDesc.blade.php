@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <div id="headers-section" class="mx-auto" style="width: 90%;">
        <h4 class="text-secondary"><span class="eng">Attach Description</span> </h4>
        {{-- Backend Modify - * Add dynamic value to '12' --}}
        {{-- <p><span class="eng">{{$details->count()}} Employees Left to apply</span><span class="mm">လျှောက်ထားရန် ဝန်ထမ်း {{$details->count()}} ဦး ကျန်ပါသည်။</span></p> --}}
    </div>

    <div id="buttons-section" class="mt-5 d-flex mx-auto justify-content-end" style="width: 80%; max-width:1200px;">
        {{-- Backend Modify - * Add url to to employee form --}}
        <a href="" data-bs-toggle="modal" data-bs-target="#addModal" class="btn btn-outline-green">Add</a>
    </div>

    <div id="data-table-section" class="mx-auto my-5" style="width: 80%; max-width:1200px;">
        <table class="table table-bordered text-center" id="desc">
            <thead>
                <tr>
                    <th scope="col" style="width: 10%;"><span class="eng">id.</span><span class="mm">id</span>
                    </th>
                    <th scope="col" style="width: 30%;"><span class="eng">name </span><span class="mm">name</span>
                    </th>
                    <th scope="col" style="width: 30%;"><span class="eng">name MM</span><span class="mm">name
                            MM</span></th>
                    {{-- <th scope="col">Action</th> --}}
                </tr>
            </thead>
            <tbody>
                @foreach ($attachDesc as $result)
                    <tr>
                        <td>{{ $result->id }}</td>
                        <td>{{ $result->name }}</td>
                        <td>{{ $result->nameMM }}</td>
                        {{-- <td></td> --}}
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    </div>
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="addModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">ADD Description</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('storeAttachDesc') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="">Name</label>
                                <input type="text" class="form-control" name="desc">
                            </div>
                            <div class="col-md-6">
                                <label for="">Name Myanmar</label>
                                <input type="text" class="form-control" name="descMM">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    @endsection

    @section('scripts')
        <script>
            $(document).ready(function() {
                $('#desc').DataTable();
            });
        </script>
    @endsection
