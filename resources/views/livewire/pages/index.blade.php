<div>
    {{-- Knowing others is intelligence; knowing yourself is true wisdom. --}}

    @foreach ($users as $user)
    <div class="user-card">
        <h2>{{ $user->name }}</h2>
        <p>Username: {{ $user->username }}</p>
        <p>Role: {{ $user->roles }}</p>
        <p>Identifier: {{ $user->person_id }}</p>
        <p>Email: {{ $user->email }}</p>
        @if ($user->phones)
        <p>Phone: {{ $user->phones->mobile }}</p>
        @endif
        <p>Joined: {{ $user->created_at->format('m-d-y') }}</p>
    </div>

    @endforeach
</div>