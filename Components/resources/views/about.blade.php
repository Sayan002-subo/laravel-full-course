<x-message-banner msg="About user message" class="success"/>


<h1>Welcome to about page....</h1>

<x-message-banner msg="About user error....." class="error"/>

<style>
  .success{
    background-color: brown;
    color: aqua;
    padding: 5px 10px;
    margin: 15px 10px;
    border-radius: 5px;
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