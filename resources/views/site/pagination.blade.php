<div>
    @foreach($users as $user)
        <p>{{ $user->name }}</p>
    @endforeach
    {{ $users->total() }}
    {{ $users->count() }}
    {{ $users->links('pagination::bootstrap-5') }}
</div>
