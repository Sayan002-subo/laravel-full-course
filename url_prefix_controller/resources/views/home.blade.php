<div>
    <h1>Welcome Home</h1>
    <a href="./about">About Page</a>
    <h3>
        <!-- {{ URL::current() }} -->
          {{ url()->current() }}
    </h3>
    
    <h3>
       <!--  {{ URL::full() }} -->
          {{ url()->full() }}
    </h3>


</div>
