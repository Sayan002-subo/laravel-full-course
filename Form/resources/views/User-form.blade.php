<div>
    <h1>Form Add New</h1>

    <form action="adduser" method="post">
        @csrf
        <div class="c">
           Name: <input type="text" placeholder="Enter user name" name="name">
        </div>
        <div>
           Email: <input type="text" placeholder="Enter user email" name="email">
        </div>
        <div>
           City: <input type="text" placeholder="Enter user city" name="city">
        </div>
        <div>
           <button>Add New User</button>
        </div>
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
</style>