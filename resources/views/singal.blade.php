
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Management</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
</head>


<div class="card shadow-sm h-100">
    <div class="card-body">
        <h2 class="card-title h4">{{ $product->name }}</h2>
        <p class="card-subtitle mb-2 text-success fw-bold fs-5">${{ $product->price }}</p>
        <p class="card-text text-muted">{{ $product->description }}</p>
    </div>
</div>
