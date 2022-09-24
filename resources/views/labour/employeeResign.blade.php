@extends('layouts.customLayout')

@section('navbar')
    <x-navbar/>
@endsection

@section('content')
    <div id="headers-section" class="mx-auto" style="width: 90%;">
        <h4 class="text-secondary"><span class="eng">Employee Resign</span> <span class="mm">နုတ်ထွက်ဝန်ထမ်း</span></h4>
    </div>
    @if($appointLabourOpening->profile_id)
    <div class="mx-auto my-5 border" style="width: 700px;" id="resign-form">
        {{-- Backend Modify - * Add appointed employee Img url --}}
        <img class="d-block" src="{{ asset('public/'.$appointLabourOpening->LabourPhotoAttach) }}" alt="" style="width:200px;margin:auto;">

        <form class="mt-3 mx-auto w-75" action="{{route('appointLabour.update',$appointLabourOpening)}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row justify-content-between mt-2">
                <p class="ms-3 col"><span class="eng">Name</span><span class="mm">နာမည်</span></p>
                {{-- Backend Modify - * Add Employee name --}}
                <p class="ms-3 ms-3 col">{{$appointLabourOpening->LabourName}}</p>
            </div>
            <div class="row mt-2">
                <p class="ms-3 col"><span class="eng">Nationality</span><span class="mm">နိုင်ငံသား</span></p>
                {{-- Backend Modify - * Add Employee Nationality --}}
                <p class="ms-3 col">{{$appointLabourOpening->nationality->NationalityName}}</p>
            </div>
            <div class="row mt-2">
                <p class="ms-3 col"><span class="eng">Passport No</span><span class="mm">နိုင်ငံကူးလက်မှတ်အမှတ်</span></p>
                {{-- Backend Modify - * Add Employee Passport No. --}}
                <p class="ms-3 col">{{$appointLabourOpening->PassportName}}3</p>
            </div>
            <div class="row mt-2">
                <p class="ms-3 col"><span class="eng">Position</span><span class="mm">ရာထူး</span></p>
                {{-- Backend Modify - * Add Employee Position --}}
                <p class="ms-3 col">{{$appointLabourOpening->position->PositionName}}</p>
            </div>
            <div class="row mt-2">
                <p class="ms-3 col"><span class="eng">Resign Date</span><span class="mm">နှုတ်ထွက်ခွင့်ပြုသည့်ရက်စွဲ</span></p>
                {{-- Backend Modify - * Add Employee Position --}}
                <input type="date" class="ms-2 col" name="resign_date"> 
            </div>
            
            <div class="row mt-2">
                <div class="mt-3">
                    <p class="ms-3 col"><span class="eng">Resign Attach</span><span class="mm">နှုတ်ထွက်ခွင့်ပြုသည့်စာ</span></p>
                    <input class="mt-2 form-control ms-3" type="file" name="resign_attach" required />
                </div>
            </div>
            <div class="mt-5 mb-3 d-flex justify-content-around">
                <a href="{{ route('appointedLabour.index') }}" class="btn btn-outline-danger">Back</a>
                <button type="submit" class="btn btn-success">Done</button>
            </div>
        </form>
    </div>
    @else
    <div class="mx-auto my-5 border" style="width: 400px;" id="resign-form">
        {{-- Backend Modify - * Add appointed employee Img url --}}
        <img class="d-block" src="{{ asset($appointLabourOpening->LabourPhotoAttach) }}" alt="" style="width:200px;margin:auto;">

        <form class="mt-3 mx-auto w-75" action="{{route('approveLabour.update',$appointLabourOpening)}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row justify-content-between">
                <p class="ms-3 col"><span class="eng">Name</span><span class="mm">နာမည်</span></p>
                {{-- Backend Modify - * Add Employee name --}}
                <p class="ms-3 ms-3 col">{{$appointLabourOpening->LabourName}}</p>
            </div>
            <div class="row">
                <p class="ms-3 col"><span class="eng">Nationality</span><span class="mm">နိုင်ငံသား</span></p>
                {{-- Backend Modify - * Add Employee Nationality --}}
                <p class="ms-3 col">{{$appointLabourOpening->nationality->NationalityName}}</p>
            </div>
            <div class="row">
                <p class="ms-3 col"><span class="eng">Passport No</span><span class="mm">နိုင်ငံကူးလက်မှတ်အမှတ်</span></p>
                {{-- Backend Modify - * Add Employee Passport No. --}}
                <p class="ms-3 col">{{$appointLabourOpening->PassportName}}3</p>
            </div>
            <div class="row">
                <p class="ms-3 col"><span class="eng">Position</span><span class="mm">ရာထူး</span></p>
                {{-- Backend Modify - * Add Employee Position --}}
                <p class="ms-3 col">{{$appointLabourOpening->position->PositionName}}</p>
            </div>
            <div class="row">
                <p class="ms-3 col"><span class="eng">Resign Date</span><span class="mm">နှုတ်ထွက်ခွင့်ပြုသည့်ရက်စွဲ</span></p>
                {{-- Backend Modify - * Add Employee Position --}}
                <input type="date" class="ms-2 col" name="resign_date"> 
            </div>
            <div class="row">
                <div class="mt-3">
                    <p class="ms-3 col"><span class="eng">Resign Attach</span><span class="mm">နှုတ်ထွက်ခွင့်ပြုသည့်စာ</span></p>
                    <input class="mt-2 form-control ms-3" type="file" name="resign_attach" required />
                </div>
            </div>
            <div class="row">
                <div class="mt-3">
                    <p class="ms-3 col"><span class="eng">MIC Permit Attach</span><span class="mm">ခန့်ထားစာ</span></p>
                    <input class="mt-2 form-control ms-3" type="file" name="permit_attach" required />
                </div>
            </div>
            <div class="mt-5 mb-3 d-flex justify-content-around">
                <a href="{{ route('appointedLabour.index') }}" class="btn btn-outline-danger">Back</a>
                <button type="submit" class="btn btn-success">Done</button>
            </div>
        </form>
    </div>
    @endif
    {{-- Some bottom spacing --}}
    <div style="height:50px;">

    </div>

@endsection

