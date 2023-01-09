@extends('layouts.adminLayout')


@section('content')
    <div class="mx-auto my-5" style="width: 95%;">
        <table class="table ">
            <thead>
                <tr>
                    <th width="10">No</th>
                    <th width="300">Name</th>
                    <th width="300">Rank</th>
                    <th>Section</th>
                    <th width="40"></th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($admins as $a)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $a->UserName }}</td>
                        <td>{{ $a->rank->RankNameMM }}</td>
                        <td class="text-wrap">
                            @foreach ($a->sections as $section)
                                <label class="badge bg-info text-dark"
                                    style="margin-top: 1px;">{{ $section->SectionName }}</label>
                            @endforeach
                        </td>

                        <td><a href="{{ route('adminSectionEdit', $a->id) }}" style="color: blue;"><i
                                    class="fa fa-edit"></i></a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
