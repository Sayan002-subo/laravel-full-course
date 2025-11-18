<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laravel CRUD 12</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <!-- Top Header with Background -->
  <div class="bg-primary text-white py-3 mb-4">
    <div class="container">
      <h2 class="fw-bold m-0 text-center">Laravel 12 CRUD Application</h2>
    </div>
  </div>

  <div class="container">

    <!-- Create Button -->
    <div class="d-flex justify-content-end mb-3">
      <a href="{{ route('products.create') }}" class="btn btn-primary">
        + Create New
      </a>
    </div>

    <!-- Table Card -->
    <div class="card shadow-sm">
      <div class="card-body p-0">
        <table class="table table-hover table-bordered align-middle mb-0">
          <thead class="table-primary text-uppercase">
            <tr>
              <th>#ID</th>
              <th>Name</th>
              <th>SKU</th>
              <th>Price</th>
              <th>Status</th>
              <th>Image</th>
              <th class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($products as $product)

          <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->sku }}</td>
            <td>{{ $product->price }}</td>
            <td>{{ $product->status }}</td>
            <td>
            @if($product->image)
          <img src="{{ asset('storage/' . $product->image) }}" width="60" alt="Product Image">
        @else
          No image
        @endif
            </td>

            <td class="text-center">
            <a href="{{ 'edit/' . $product->id }}" class="btn btn-warning btn-sm me-1">Edit</a>
            <form action="{{ route('products.destroy', $product->id) }}" method="POST"
              style="display:inline-block;">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </form>

            </td>
          </tr>

      @endforeach


          </tbody>
        </table>
      </div>
    </div>

  </div>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>