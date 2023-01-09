@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .tabcontent {
            margin-left: 25px;
            width: 96%;
            padding: 10px;
            border: 1px solid #eae5e5;
        }

        @media screen and (min-width: 676px) {
            .modal-dialog {
                max-width: 700px;
                /* New width for default modal */
            }
        }
    </style>

    <div class="container">
        <div class="tabcontent mt-5">
            @if ($amend->AmendType == 'cmp')
                <h6 class="my-4 ms-1 text-primary">CMP မှ FOB သို့ပြောင်းလဲခြင်း (သို့မဟုတ်) FOB မှ CMP သို့ ပြောင်းလဲခြင်း
                </h6>
            @else
                <h5 class="my-4 ms-1 text-primary">SKD မှ CKD သို့ပြောင်းလဲခြင်း (သို့မဟုတ်) CKD မှ SKD သို့ ပြောင်းလဲခြင်း
                </h5>
            @endif

            <table class="table table-bordered m-2 text-center">
                <thead>
                    <th><span class="eng">Original Business System</span><span
                            class="mm">မူလလုပ်ငန်းဆောင်ရွက်မှုစနစ်</span></th>
                    <th><span class="eng">Amend Business System</span><span class="mm">ယခုပြင်ဆင်မည့်
                            လုပ်ငန်းဆောင်ရွက်မှုစနစ်</span></th>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $history->businessSystem->name }}</td>
                        <td>{{ $amend->businessSystem->name }}</td>
                    </tr>
                </tbody>
            </table>
            <br>
            <div class="mx-2">
                <h4 class="mb-4"><span class="eng">Attachments</span><span class="mm">ဖိုင်တွဲများ</span></h4>
                @foreach ($attaches as $attach)
                    <div class="row">
                        <div class="col">
                            <p>{{ $attach->attach_description->name }}</p>
                        </div>
                        <div class="col">
                            <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View</a>
                        </div>
                    </div>
                    <hr class="text-center" style="max-width: 95%;">
                @endforeach
            </div>
        </div>
        <br><br>
    @endsection
