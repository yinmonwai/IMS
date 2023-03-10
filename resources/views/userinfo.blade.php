<h1> Users </h1>
<table>
    @foreach ($users as $user)
        @if (auth()->user()?->id === $user->id)
            <tr>
                <td><a href="/switch/users/{{$user->id}}">{{$user->name}}</a>*</td>
            </tr>
        @else
            <tr>
                <td><a href="/switch/users/{{$user->id}}">{{$user->name}}</a></td>
            </tr>
        @endif
    @endforeach
</table>

<h1> Admins </h1>
<table>
    @foreach ($admins as $admin)
        @if (auth('admin')->user()?->id === $admin->id)
            <tr>
                <td><a href="/switch/admins/{{$admin->id}}">{{$admin->UserName}}</a>*</td>
            </tr>
        @else
            <tr>
                <td><a href="/switch/admins/{{$admin->id}}">{{$admin->UserName}}</a></td>
            </tr>
        @endif
    @endforeach
</table>

