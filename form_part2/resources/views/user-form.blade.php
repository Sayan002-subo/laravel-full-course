<div>
    <h1>Add New User</h1>



    <form action="adduser" method="post">
        @csrf

        <div class="c">
           Name: <input type="text" placeholder="Enter user name" name="name" value="{{ old('name') }}"
           class="{{ $errors->first('name') ? 'input-error':'' }}">
           <span style="color: brown">@error('name'){{ $message }}@enderror</span>
        </div>
        <div>
           Email: <input type="text" placeholder="Enter user email" name="email" value="{{ old('email') }}"
           class="{{ $errors->first('email') ? 'input-error':'' }}">
           <span style="color: brown">@error('email'){{ $message }}@enderror</span>
        </div>
        <div>
           City: <input type="text" placeholder="Enter user city" name="city" value="{{ old('city') }}"
           class="{{ $errors->first('email') ? 'input-error':'' }}">
           <span style="color: brown">@error('city'){{ $message }}@enderror</span>
        </div>
        <div>
            <h3>Users Skills</h3>
            <input type="checkbox" name="skill[]" value="PHP" id="php">
            <label for="">PHP</label>
            <input type="checkbox" name="skill[]" value="JAVA" id="java">
            <label for="">JAVA</label>
            <input type="checkbox" name="skill[]" value="JS" id="js">
            <label for="">JS</label>
            <input type="checkbox" name="skill[]" value="PYTHON" id="python">
            <label for="">PYTHON</label>

            <span style="color: brown">@error('skill'){{ $message }}@enderror</span>
        </div>

        <div>
            <h3>Select Gender</h3>
            <input type="checkbox" name="gender" value="male" id="male">
            <label for="">Male</label>
            <input type="checkbox" name="gender" value="female" id="female">
            <label for="">Female</label>
            <input type="checkbox" name="gender" value="other" id="other">
            <label for="">Other</label>
            <span style="color: brown">@error('gender'){{ $message }}@enderror</span>
        </div>

        <!-- <div>
            <h3>City</h3>
            <select name="city" id="city">
                <option value="kolkate">Kolkata</option>
                <option value="Delhi">Delhi</option>
                <option value="Mumbai">Mumbai</option>
            </select>
        </div> -->

        <div>
            <h3>Age</h3>
            <input type="range" name="age" min="18" max="100">
        </div>

        <button>Submit</button>

    </form>
</div>

<style>
    input{
        border: 1 px solid red;
        height: 35px;
        width: 200px;
        border-radius: 5px;
        color: yellowgreen;
        margin: 5px 10px;
    }
    .input{
        margin: 10px;
    }
    button{
        height: 35px;
        width: 150px;
        border-radius: 5px;
        margin: 20px 30px;
        cursor: pointer;
        background-color: yellowgreen;
    }
    .input-error{
        border: 1px solid red;
        color: red;
    }
</style>
