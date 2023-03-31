<button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#errors">
    <span class="en">View Last Errors</span>
    <span class="mm">လိုအပ်ချက်များအားကြည့်ရည်</span>
</button>

@if (old('apply'))
    <script>
        $(() => $('#errors').modal('show'))
    </script>
@endif
<x-modal id="errors">
    <x-slot name="title" class="bg-danger text-white text-lg">
        <span class="en">Errors</span>
        <span class="mm">လိုအပ်ချက်များ</span>
    </x-slot>
    <ol class="list-group list-group-numbered">
        @foreach ($errors->all() as $error)
            <li class="list-group-item list-group-item-danger">{{ $error }}</li>
        @endforeach
    </ol>
</x-modal>
