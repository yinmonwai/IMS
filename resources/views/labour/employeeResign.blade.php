@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <div id="headers-section" class="mx-auto" style="width: 90%;">
        <h4 class="text-secondary text-center"><span class="en">Employee Resign</span> <span
                class="mm">နှုတ်ထွက်ဝန်ထမ်း</span></h4>
    </div>
    @if ($appointLabourOpening->profile_id)
        <div class="mx-auto my-5 border" style="width: 700px;" id="resign-form">
            {{-- Backend Modify - * Add appointed employee Img url --}}
            <img class="d-block" src="{{ asset('public/' . $appointLabourOpening->LabourPhotoAttach) }}" alt=""
                style="width:200px;margin:auto;">

            <form class="mt-3 mx-auto w-75" action="{{ route('appointLabour.update', $appointLabourOpening) }}"
                method="post" enctype="multipart/form-data">
                @csrf
                <div class="row ">
                    <p class="col-6"><span class="en">Name</span><span class="mm">နာမည်</span></p>
                    {{-- Backend Modify - * Add Employee name --}}
                    <p class="col-6 text-center">{{ $appointLabourOpening->LabourName }}</p>
                </div>
                <div class="row">
                    <p class="col-6"><span class="en">Nationality</span><span class="mm">နိုင်ငံသား</span></p>
                    {{-- Backend Modify - * Add Employee Nationality --}}
                    <p class="col-6 text-center">{{ $appointLabourOpening->nationality->NationalityName }}</p>
                </div>
                <div class="row">
                    <p class="col-6"><span class="en">Passport No</span><span
                            class="mm">နိုင်ငံကူးလက်မှတ်အမှတ်</span></p>
                    {{-- Backend Modify - * Add Employee Passport No. --}}
                    <p class="col-6 text-center">{{ $appointLabourOpening->PassportNo }}</p>
                </div>
                <div class="row">
                    <p class="col-6"><span class="en">Position</span><span class="mm">ရာထူး</span></p>
                    {{-- Backend Modify - * Add Employee Position --}}
                    <p class="col-6 text-center">{{ $appointLabourOpening->position->PositionName }}</p>
                </div>
                <div class="row mt-3">
                    <p class="col-6"><span class="en">Resign Date</span><span
                            class="mm">နှုတ်ထွက်ခွင့်ပြုသည့်ရက်စွဲ</span></p>
                    {{-- Backend Modify - * Add Employee Position --}}
                    <input required type="date" class="col-6 form-control" name="resign_date">
                </div>

                <div class="row mt-3">
                    <p class="col-6">
                        <span class="en">Departure Date</span>
                        <span class="mm">ပြည်ပသို့ ထွက်ခွာမည့်နေ့</span>
                    </p>
                    <input required type="date" class="col-6 form-control" name="departure_date">
                </div>

                <div class="row mt-3">
                    <p class="col-6"><span class="en">Resign Attach</span><span
                            class="mm">နှုတ်ထွက်ခွင့်ပြုသည့်စာ</span></p>
                    <input accept="application/pdf" class="form-control" type="file" name="resign_attach" required />
                    @error('resign_attach')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="row mt-4">
                    <p class="col-12"><span class="en">MIC Permit Attach</span><span
                            class="mm">ကော်မရှင်မှ ခွင့်ပြုသည့် ခန့်ထားစာ</span></p>
                    <input accept="application/pdf" class="form-control" type="file" name="permit_attach" required />
                    @error('permit_attach')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="row mt-3">
                    <p class="col-6"><span class="en">Airline Ticket</span><span
                            class="mm">လေယာဉ် လက်မှတ်</span></p>
                    <input accept="application/pdf" class="form-control" type="file" name="airlineticket" required />
                    @error('airlineticket')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="row mt-3">
                    <p class="col-6"><span class="en">Passport</span><span
                            class="mm">နိုင်ငံကူးလက်မှတ်</span></p>
                    <input accept="application/pdf" class="form-control" type="file" name="passport_attach" required />
                    @error('passport_attach')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mt-5 mb-3 d-flex justify-content-around">
                    <a href="{{ route('appointedLabour.index') }}" class="btn btn-outline-danger">Back</a>
                    <button type="submit" class="btn btn-success">Done</button>
                </div>
            </form>
        </div>
    @else
        <div class="container">
            <div class="row">
                <div class="col-3"></div>
                <div class="col-6">
                    <div class="mx-auto my-5 border shadow-sm" id="resign-form">
                        {{-- Backend Modify - * Add appointed employee Img url --}}


                        <form class="mt-3 mx-auto w-75" action="{{ route('approveLabour.update', $appointLabourOpening) }}"
                            method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="text-center mb-3">
                                {{-- <img class="d-block" src="{{ asset($appointLabourOpening->LabourPhotoAttach) }}" alt="" style="width:200px;margin:auto;"> --}}
                                <img src="{{ asset('public/profile_attach/' . $appointLabourOpening->LabourPhotoAttach) }}"
                                    alt="" width="100" height="100"
                                    style="object-fit: cover; border-radius:100%;">
                            </div>
                            <div class="row">
                                <p class="col-6"><span class="en">Name</span><span class="mm">နာမည် </span></p>
                                {{-- Backend Modify - * Add Employee name --}}
                                <p class="col-6 text-center">{{ $appointLabourOpening->LabourName }}</p>
                            </div>
                            <div class="row">
                                <p class="col-6"><span class="en">Nationality</span><span
                                        class="mm">နိုင်ငံသား</span></p>
                                {{-- Backend Modify - * Add Employee Nationality --}}
                                <p class="col-6 text-center">{{ $appointLabourOpening->nationality->NationalityName }}</p>
                            </div>
                            <div class="row">
                                <p class="col-6"><span class="en">Passport No</span><span
                                        class="mm">နိုင်ငံကူးလက်မှတ်အမှတ်</span></p>
                                {{-- Backend Modify - * Add Employee Passport No. --}}
                                <p class="col-6 text-center">{{ $appointLabourOpening->PassportName }}3</p>
                            </div>
                            <div class="row">
                                <p class="col-6"><span class="en">Position</span><span class="mm">ရာထူး</span></p>
                                {{-- Backend Modify - * Add Employee Position --}}
                                <p class="col-6 text-center">{{ $appointLabourOpening->position->PositionName }}</p>
                            </div>
                            <div class="row mt-3">
                                <p class="col-6"><span class="en">Resign Date</span><span
                                        class="mm">နှုတ်ထွက်ခွင့်ပြုသည့်ရက်စွဲ</span></p>
                                {{-- Backend Modify - * Add Employee Position --}}
                                <input class="col-6 form-control" type="date" name="resign_date">
                            </div>

                            <div class="row mt-3">
                                <p class="col-6">
                                    <span class="en">Departure Date</span>
                                    <span class="mm">ပြည်ပသို့ ထွက်ခွာမည့်နေ့</span>
                                </p>
                                <input required type="date" class="col-6 form-control" name="departure_date">
                            </div>

                            <div class="row mt-3">
                                <p class="col-6"><span class="en">Resign Attach</span><span
                                        class="mm">နှုတ်ထွက်ခွင့်ပြုသည့်စာ</span></p>
                                <input class="form-control" type="file" name="resign_attach" required />
                            </div>
                            <div class="row mt-4">
                                <p class="col-12"><span class="en">MIC Permit Attach</span><span
                                        class="mm">ကော်မရှင်မှ ခွင့်ပြုသည့် ခန့်ထားစာ</span></p>
                                <input class="form-control" type="file" name="permit_attach" required />
                            </div>
                            <div class="row mt-3">
                                <p class="col-6"><span class="en">Airline Ticket</span><span
                                        class="mm">လေယာဉ် လက်မှတ်</span></p>
                                <input class="form-control" type="file" name="airlineticket" required />
                            </div>
                            <div class="row mt-3">
                                <p class="col-6"><span class="en">Passport</span><span
                                        class="mm">နိုင်ငံကူးလက်မှတ်</span></p>
                                <input accept="application/pdf" class="form-control" type="file" name="passport_attach" required />
                                @error('passport_attach')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mt-5 mb-3 d-flex justify-content-around">
                                <a href="{{ route('appointedLabour.index') }}" class="btn btn-outline-danger">Back</a>
                                <button type="submit" class="btn btn-success">Done</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-3"></div>
            </div>
        </div>
    @endif
    {{-- Some bottom spacing --}}
    <div style="height:50px;">

    </div>
@endsection
