{{-- <script src="https://cdn.tailwindcss.com"></script> --}}

<a href="/switch/users/">Logout</a>
<a href="/home">Home</a>
<a href="/dashboard">Dashboard</a>
<hr />
<h1> Users </h1>
<div>
    @foreach ($users as $user)
        <div>
            <a href="{{ route('switch', $user->id) }}">
                {{ $user->name }} - {{  $user->email }} - {{ $user->company_name }}
            </a>
            @if (auth()->user()?->id === $user->id)
                *
            @endif
        </div>
    @endforeach
</div>

<h1> Admins </h1>
<div>
    @foreach ($admins as $admin)
        <div>
            <a href="{{ route('switch', [$admin->id, 'admin']) }}">
                {{ $admin->UserName }}
            </a>
            @if (auth('admin')->user()?->id === $admin->id)
                *
            @endif
        </div>
    @endforeach
</div>
