<div>
    <h1>This is Edit Form</h1>



    <form action="/update/{{ $editdata->id }}" method="post">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $editdata->name }}" placeholder="Enter your name">
       
        <br><br>
        <input type="email" name="email" value="{{ $editdata->email }}" placeholder="Enter your email">
         
        <br><br>
        <input type="number" name="phone" value="{{ $editdata->phone }}" placeholder="Enter your phone number">
         
        <br><br>

        <button>Update</button>
        <br><br>
        <button><a href="/addstudentlist">Back</a></button>
        
    </form>
</div>
