<table class="table table-bordered table-responsive text-center{{ $changeLocofInv? 'd-none':'' }} ">
    <thead>
        <tr>
            <th colspan="2">{{ $header }}</th>
        </tr>
        {{-- <tr>
            <th>ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</th>
            <th></th>
            <th>မူလ</th>
            @if ($increaseInvPeriod)
                <th>ယခုတိုးမြှင့်</th>
            @endif
            <th>ယခုပြင်ဆင်ချက်</th>
        </tr> --}}
    </thead>
    <tbody>
        @php
            // origin investor data

            $phone_label = "ဖုန်း";
            $fax_label = "ဖက်စ်";
            $email_label = "အီးမေးလ်";
            $foreign_address_label="ပြည်ပလိပ်စာ";

            // $new_phone_label;
        @endphp

        @if($header=="မူလ")
            @if($investorAmendHistory->main_investor_type==1)
                @include('amendments.investorIndividual',[
                    'investor'=>$investorAmendHistory
                ])
            @elseif($investorAmendHistory->main_investor_type==2)
                @include('amendments.investorCompany',[
                    'investor'=>$investorAmendHistory
                ])
            @elseif($investorAmendHistory->main_investor_type==3)
                @include('amendments.investorGovernment',[
                    'investor'=>$investorAmendHistory
                ])
            @endif
        @endif
        @if($header=="ယခု ပြင်ဆင်ချက်")
            @if($investorAmend->main_investor_type==1)
                @include('amendments.investorIndividual',[
                    'investor'=>$investorAmend
                ])
            @elseif($investorAmend->main_investor_type==2)
                @include('amendments.investorCompany',[
                    'investor'=>$investorAmend
                ])
            @elseif($investorAmend->main_investor_type==3)
                @include('amendments.investorGovernment',[
                    'investor'=>$investorAmend
                ])
            @endif
        @endif
        
    </tbody>
</table>
