<div>
    <h1>User Login</h1>

    <form action="/user" method="post">  
        @csrf
        <input type="text" name="name" placeholder="Enter name">
        <br>
        <br>

         <input type="password" name="password" placeholder="Enter password">
        <br>
        <br>

        <button>Login</button>

    </form>
</div>
