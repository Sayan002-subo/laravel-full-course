<div>
    <h1>Add New Student</h1>

    <form action="addclgstudent" method="post">
        @csrf
        <input type="text" name="name" placeholder="Enter your name">
        <span style="color:red">
            @error('name')
            {{ $message }}
            @enderror
        </span>
        <br><br>
        <input type="email" name="email" placeholder="Enter your email">
         <span style="color:red">
            @error('email')
            {{ $message }}
            @enderror
        </span>
        <br><br>
        <input type="nuber" name="phone" placeholder="Enter your phone number">
         <span style="color:red">
            @error('phone')
            {{ $message }}
            @enderror
        </span>
        <br><br>

        <button>Add student</button>
        
    </form>
</div>
