<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Show Category - SantriKoding.com</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: lightgray">

    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <h3>{{ $category->name }}</h3>
                        <hr/>
                        <p><strong>Description:</strong> {{ $category->description ?? 'No description available' }}</p>
                        <p><strong>Created At:</strong> {{ $category->created_at->format('d-m-Y H:i:s') }}</p>
                        <p><strong>Updated At:</strong> {{ $category->updated_at->format('d-m-Y H:i:s') }}</p>
                        
                        <hr/>
                        
                        <h5>Products in this Category:</h5>
                        @if($category->products->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Image</th>
                                            <th>Title</th>
                                            <th>Price</th>
                                            <th>Stock</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($category->products as $product)
                                            <tr>
                                                <td class="text-center">
                                                    <img src="{{ asset('/storage/products/'.$product->image) }}" class="rounded" style="width: 100px">
                                                </td>
                                                <td>{{ $product->title }}</td>
                                                <td>{{ "Rp " . number_format($product->price,2,',','.') }}</td>
                                                <td>{{ $product->stock }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">
                                No products found in this category.
                            </div>
                        @endif
                        
                        <a href="{{ route('categories.index') }}" class="btn btn-md btn-secondary">BACK</a>
                        <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-md btn-primary">EDIT</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>