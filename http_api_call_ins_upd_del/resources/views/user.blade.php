<div>
    <h1>Welcome User Page...</h1>
    <ul>
        @foreach ($data->results as $user)
        <li>
            <span>Name:</span>
            <b>{{ $user->name->first }} {{ $user->name->last }}</b><br>
        </li>
        <li>
            <span>Title:</span>
            <b>{{ $user->name->title }}</b><br>
        </li>
        
        <li>
            <span>Email:</span>
            <b>{{ $user->email }}</b><br>
        </li>
        <li>
            <span>Phone:</span>
            <b>{{ $user->phone }}</b><br>
        </li>
        
        @endforeach
    </ul>
</div>
