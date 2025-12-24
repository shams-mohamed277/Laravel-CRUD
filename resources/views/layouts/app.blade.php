<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Product Management</title>
    <link rel="stylesheet" href="{{asset('bootstrap.min.css')}}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar bg-light">
  <div class="container-fluid ">
    <a class="navbar-brand fw-bold fs-4 text-dark" href="{{route('products.index')}}">Product Management</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav  me-auto mb-2 mb-lg-0  gap-3">
        <li class="nav-item ">
          <a class="nav-link fw-bold text-dark " href="{{route('products.index')}}">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-bold text-dark" href="{{route('products.create')}}">Add Products</a>
        </li>
      </ul>
</div>
</div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>
<script src="{{asset('bootstrap.bundle.js')}}"></script>
</body>
</html>