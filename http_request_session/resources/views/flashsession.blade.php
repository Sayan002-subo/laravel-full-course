<div>
    <h1>Flash Session Add User</h1>

    <form action="flashsession" method="post">  
        @csrf
        <input type="text" name="name" placeholder="Enter name here">
        <br>
        <br>

         <input type="email" name="email" placeholder="Enter email here">
        <br>
        <br>

         <input type="number" name="phone" placeholder="Enter phone no">
        <br>
        <br>

        <button>Add User</button>

    </form>
</div>
</div>
