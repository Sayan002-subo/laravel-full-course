
<x-message-banner msg="User login successfully" class="success"/>
<x-message-banner msg="User signup successfully" class="success"/>

<h1>Home Page</h1>

<br><br>
<x-message-banner msg="Please try again wrong password" class="error"/>
<x-message-banner msg="You are tring to a wrong password" class="warning"/>


<style>
  .success{
    background-color: green;
    color: aqua;
    padding: 5px 10px;
    margin: 15px 10px;
    border-radius: 5px;
    display: inline-block;
  }

  .error{
    background-color: red;
    color: black;
    padding: 5px 10px;
    margin: 15px 10px;
    border-radius: 5px;
    display: inline-block;
  }

  .warning{
    background-color: yellowgreen;
    color: black;
    padding: 5px 10px;
    margin: 15px 10px;
    border-radius: 5px;
    display: inline-block;
  }
</style>