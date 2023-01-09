@extends('layouts.adminLayout')


@section('content')
    <div class="container" style="border-radius: 10px; border: 2px solid green; padding: 15px 15px;">
        <h4 class="mb-3">Admin Section</h4>
        <form method="POST" action="{{ route('adminSectionStore') }}">
            @csrf
            <label><b>Name</b></label>
            <p>{{ $admin->UserName }}</p>
            <input type="hidden" value="{{ $admin->id }}" name="admin_id">

            <label class="mt-3"><b>Sections</b></label><br>
            @foreach ($sections as $section)
                <label class="checkbox-inline mt-3 me-5">
                    <input type="checkbox" id="section_id" name="section_id[]" value="{{ $section->id }}"
                        {{ $admin->sections->contains($section->id) ? 'checked' : '' }}>
                    <span class="mr-4">{{ $section->SectionName }}</span>
                </label>
            @endforeach
            <br>
            <button class="btn btn-success btn mt-3">Save</button>
            <a href="{{ URL::previous() }}" class="btn btn-danger btn mt-3">Back</a>
        </form>
    </div>
@endsection
