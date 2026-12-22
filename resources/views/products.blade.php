
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Management</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

<main class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Users</h1>
        <a href="{{route('products.create')}}" class="btn btn-primary">Add User</a>
    </div>

    
    <div class="card shadow-sm"></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Description</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($products as  $product)
                       

                        <tr>
                            <td>{{$product->id}}</td>
                            <td>{{$product->name}}</td>
                            <td>{{$product->price}}</td>
                            <td><span class="badge bg-success">{{$product->description}}</span></td>
                            <td class="text-end">
                                <a href="{{route('products.show',$product->id)}}" class="btn btn-sm btn-outline-secondary">View</a>
                                <a href="{{route('products.edit',$product->id)}}" class="btn btn-sm btn-outline-primary">Edit</a>
<form action="{{ route('products.destroy', $product->id) }}" method="POST">
    @csrf
    @method('DELETE')

    <button class="btn btn-sm btn-outline-danger">
        Delete
    </button>
</form>                            </td>
                        </tr>

                    </tbody>
                        @endforeach

                </table>
            </div>
        </div>
    </div>


    

</main>

</body>
</html>
