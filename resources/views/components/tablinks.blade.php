<div {{ $attributes->class(['row']) }}>
    <div class="col g-0 d-flex flex-wrap gap-1">
        <a href="{{ route('proposal.index') }}" @class(["tab-link", "current" => Route::is('proposal.index')])>
            <span class="en">Company Profile</span>
            <span class="mm">ကုမ္ပဏီ အချက်အလက်</span>
        </a>
        <a href="{{ route('proposal.investor.index') }}" @class(["tab-link", "current" => Route::is('proposal.investor.index')])>
            <span class="en">Investor Info</span>
            <span class="mm">ရင်းနှီးမြှုပ်နှံသူ အချက်အလက်</span>
        </a>
        <a href="{{ route('proposal.business.index') }}" @class(["tab-link", "current" => Route::is('proposal.business.index')])>
            <span class="en">Business Data</span>
            <span class="mm">စီးပွားရေး အချက်အလက်</span>
        </a>
        <a href="{{ route('proposal.location.index') }}" @class(["tab-link", "current" => Route::is('proposal.location.index')])>
            <span class="en">Investment Location</span>
            <span class="mm">ရင်းနှီးမြှုပ်နှံသည့် အရပ်ဒေသ</span>
        </a>
        <a href="{{ route('proposal.capital.index') }}" @class(["tab-link", "current" => Route::is('proposal.capital.index')])>
            <span class="en">Capital</span>
            <span class="mm">ငွေကြေးအရင်းအနှီး</span>
        </a>
        <a href="{{ route('proposal.labour.index') }}" @class(["tab-link", "current" => Route::is('proposal.labour.index')])>
            <span class="en">Labour</span>
            <span class="mm">အလုပ်သမား</span>
        </a>
        <a href="{{ route('proposal.machine.index') }}" @class(["tab-link", "current" => Route::is('proposal.machine.index')])>
            <span class="en">Machine</span>
            <span class="mm">စက်ပစ္စည်း</span>
        </a>
        <a href="{{ route('proposal.raw.index') }}" @class(["tab-link", "current" => Route::is('proposal.raw.index')])>
            <span class="en">Raw</span>
            <span class="mm">ကုန်ကြမ်း</span>
        </a>
        <a href="{{ route('proposal.production.index') }}" @class(["tab-link", "current" => Route::is('proposal.production.index')])>
            <span class="en">Production/Service</span>
            <span class="mm">ထုတ်ကုန်/ဝန်ဆောင်မှု</span>
        </a>
        <a href="{{ route('proposal.attachment.index') }}" @class(["tab-link", "current" => Route::is('proposal.attachment.index')])>
            <span class="en">Attachment</span>
            <span class="mm">ဖိုင်တွဲများ</span>
        </a>
    </div>
</div>
<style>
    .tab-link {
        text-decoration: none;
        background-color: #9894e5;
        color: white;
        float: left;
        padding: 8px 16px;
        transition: 0.2s;
        font-size: 15px;
    }

    .tab-link:hover {
        background-color: #7a7acf;
    }

    .tab-link.current {
        background-color: #524bef;
    }

    .tabcontent {
        -webkit-animation: fadeEffect 1s;
        animation: fadeEffect 1s;
    }
</style>
