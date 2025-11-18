@includeif('common.header')
<h1>This is our Home Page of Blade Template(Example).....</h1>
<!-- <h1>{{ rand() }}</h1>
<h1>{{ $users[2] }}</h1> -->

<h1>{{ $name }}</h1>

@includeif('common.inner', ['page'=>"This is the common home page"])

@if ($name == 'sayan')
<h1>This is sayan</h1>

@elseif($name == 'shrabani')
<h1>This is shrsbani</h1>

@elseif($name == 'myjaan')
<h1>Yes This is my jaan</h1>
@endif

@foreach ($users as $user)
<h2>{{ $user }}</h2>

@endforeach
