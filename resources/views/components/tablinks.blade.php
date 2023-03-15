<div class="tab row">
    <div class="col">
        <a href="#profile" class="tablinks">
            <span class="en">Investor Info</span>
            <span class="mm">ရင်းနှီးမြှုပ်နှံသူ အချက်အလက်</span>
        </a>
        <a href="#businessData" class="tablinks">
            <span class="en">Business Data</span>
            <span class="mm">စီးပွားရေး အချက်အလက်</span>
        </a>
        <a href="#land" class="tablinks">
            <span class="en">Investment Location</span>
            <span class="mm">ရင်းနှီးမြှုပ်နှံသည့် အရပ်ဒေသ</span>
        </a>
        <a href="#capital" class="tablinks">
            <span class="en">Capital</span>
            <span class="mm">ငွေကြေးအရင်းအနှီး</span>
        </a>
        <a href="#Labour" class="tablinks">
            <span class="en">Labour</span>
            <span class="mm">အလုပ်သမား</span>
        </a>
        <a href="#machine" class="tablinks">
            <span class="en">Machine</span>
            <span class="mm">စက်ပစ္စည်း</span>
        </a>
        <a href="#raw" class="tablinks">
            <span class="en">Raw</span>
            <span class="mm">ကုန်ကြမ်း</span>
        </a>
        <a href="#production" class="tablinks">
            <span class="en">Production/Service</span>
            <span class="mm">ထုတ်ကုန်/ဝန်ဆောင်မှု</span>
        </a>
        <a href="#attachment" class="tablinks">
            <span class="en">Attachment</span>
            <span class="mm">ဖိုင်တွဲများ</span>
        </a>
    </div>
    <hr class="m-0" />
</div>
<style>
    .tab {
        overflow: hidden;
        /*border: 1px solid #ccc;*/
        /*background-color: #f1f1f1;*/
    }

    /* Style the buttons inside the tab */
    .tablinks {
        text-decoration: none;
        background-color: #9894e5;
        color: white;
        float: left;
        border: none;
        outline: none;
        cursor: pointer;
        padding: 14px 16px;
        transition: 0.3s;
        font-size: 15px;
    }

    /* Change background color of buttons on hover */
    .tab .tablinks:hover {
        background-color: #7a7acf;
    }

    /* Create an active/current tablink class */
    .tab .tablinks.current {
        background-color: #524bef;
    }

    /* Style the tab content */
    .tabcontent {
        display: none;
        -webkit-animation: fadeEffect 1s;
        animation: fadeEffect 1s;
    }

    .tabcontent.current {
        display: block;
    }
</style>
<script>
    $(window).on('popstate', () => navigate())
    $(() => navigate())

    function navigate(hash = location.hash || sessionStorage.hash || '#profile') {
        location.hash = sessionStorage.hash = hash
        $('.tablinks.current, .tabcontent.current').removeClass('current')
        $(hash).addClass('current')
        $('.tablinks').filter((_, v) => $(v).attr('href') === hash)
            .addClass('current')
        $(window).trigger('resize')
    }
    $('.tablinks').click(function(e) {
        e.preventDefault()
        const hash = this.getAttribute('href')
        history.pushState(null, null, hash)
        navigate(hash)
    })
</script>
