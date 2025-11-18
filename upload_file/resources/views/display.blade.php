@if(isset($path))
    <img src="{{ url('storage/' . $path) }}" alt="Uploaded Image">
@else
    <p>No image uploaded.</p>
@endif

{{ $path }}