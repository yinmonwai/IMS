@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <style>
        .tabcontent {
            padding: 6px 12px;
            border: 1px solid #ccc;
            width: 80%;
            margin: auto;
        }
        .content {
            padding: 6px 0px;
            width: 80%;
            margin: auto;
        }
    </style>
    <div id="NoteSheet" class="tabcontent mb-3">
        @include('applyFormShow.showForm')
    </div>
    <div class=" d-flex justify-content-start mb-3 content">
        <a href="{{ route('home') }}" class="btn btn-outline-dark">Back</a>
    </div>

    <?php
    function en2mmNumber($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $my, (string) $content);
    }
    ?>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scripts')
@endsection
