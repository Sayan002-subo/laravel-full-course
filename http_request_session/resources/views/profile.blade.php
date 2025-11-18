<div>
    <h1>Welcome to Profile Page</h1>

    @if (session('name'))
    <h1>Welcome {{ session('name') }}</h1>
    @else
    <h1>No Session user found <a href="login">Login</a></h1> 
    @endif

    <a href="logout">Logout</a>
    {{ session('allData')['password'] }}
</div>
