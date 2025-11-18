<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Product Form</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">

  <div class="container mt-5">

    <div class="card shadow">
      <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Create Product</h4>
      </div>
      <div class="card-body">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="name" class="form-label">Product Name</label>
              <input type="text" class="form-control" value="{{ old('name') }}" id="name" name="name" placeholder="Enter product name" />

              @error('name')
              <p class="text-danger">{{ $message }}</p>
              @enderror
            </div>
            <div class="col-md-6">
              <label for="sku" class="form-label">SKU</label>
              <input type="text" class="form-control" value="{{ old('sku') }}" id="sku" name="sku" placeholder="Enter SKU" />

              @error('sku')
              <p class="text-danger">{{ $message }}</p>
              @enderror
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label for="price" class="form-label">Price ($)</label>
              <input type="number" step="0.01" class="form-control" value="{{ old('price') }}" id="price" name="price" placeholder="Enter price" />

              @error('price')
              <p class="text-danger">{{ $message }}</p>
              @enderror
            </div>
            <div class="col-md-6">
              <label for="image" class="form-label">Product Image</label>
              <input class="form-control" type="file" id="image" name="image" />

              @error('image')
              <p class="text-danger">{{ $message }}</p>
              @enderror
            </div>
          </div>

          <div class="mb-3">
            <label for="status" class="form-label" value="{{ old('status') }}">Status</label>
            <select class="form-select" id="status" name="status">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>

          <div class="text-end">
            <button type="submit" class="btn btn-success">Submit</button>
            <button type="reset" class="btn btn-secondary">Reset</button>
          </div>

        </form>
      </div>
    </div>

  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
