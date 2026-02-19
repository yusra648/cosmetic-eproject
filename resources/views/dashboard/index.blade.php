@extends('dashboard.layout.hf')
@section('content')
      <!-- partial -->
      <div class="main-panel pt-4" >
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                  <h3 class="font-weight-bold">Welcome {{ session('name') ?? 'Guest' }}</h3>
                  <h6 class="font-weight-normal mb-4">All systems are running smoothly!</h6>
                </div>
<!-- Users Record -->
<table class="table"  id="userRecord">
  <thead>
    <h3 class="font-weight-bold">Users Record</h3>
    <tr>
      <th>#</th>
      <th>Name</th>
      <th>Email</th>
      <th>Password</th>
      <th>Gender</th>
      <th>Joined At</th>
    </tr>
  </thead>
  <tbody>
    @foreach($users as $index => $user)
      <tr>
        <th scope="row">{{ $index+1 }}</th>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ substr($user->password, 0, 10) . '...' }}</td>
        <td>{{ $user->gender ?? 'N/A' }}</td>
        <td>{{ $user->created_at->format('d M Y') }}</td>
      </tr>
    @endforeach
  </tbody>
</table>

<!-- Orders List -->
<div class="table-responsive">
  <table class="table " id="orderlist">
  <thead>
    <h2 class="">Orders List</h2>
    <tr>
      <th>#</th>
      <th>User (Registered)</th>
      <th>Full Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Product</th>
      <th>Quantity</th>
      <th>Address</th>
      <th>Status</th>
      <th>Ordered At</th>
    </tr>
  </thead>
  <tbody>
    @foreach($orders as $index => $order)
      <tr>
        <th scope="row">{{ $index+1 }}</th>
        <!-- agar user_id hai to user ka naam warna guest ka naam -->
        <td>{{ $order->user->name ?? 'Guest User' }}</td>
        <td>{{ $order->full_name }}</td>
        <td>{{ $order->email }}</td>
        <td>{{ $order->phone_number }}</td>
        <td>{{ $order->product_name }}</td>
        <td>{{ $order->quantity }}</td>
        <td>{{ $order->delivery_address }}</td>
        <td>
          <span class="badge 
            @if($order->status == 'Pending') bg-warning 
            @elseif($order->status == 'Completed') bg-success 
            @else bg-secondary 
            @endif">
            {{ $order->status }}
          </span>
        </td>
        <td>{{ $order->created_at->format('d M Y') }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
</div>

<!-- Add Product -->
 <div class="container" id="addproduct">
    <form action="{{ route('product.insert') }}" method="post" enctype="multipart/form-data">
  <h2>Add Product</h2>

@csrf 
<input type="text" name="proname" placeholder="Product Name" class="form-control">
<input type="text" name="proprice" placeholder="Product Price" class="form-control">
<input type="file" name="proimg" placeholder="Product Image" class="form-control">

<button type="submit" class="btn btn-primary ">Add Product</button>
    </form>
                     </div>
                     <!-- update product  -->
        <table class="table" id="updatepro">
  <thead>
    <h2 class="">Update Product</h2>
    <tr>
      <th>#</th>
      <th>Product Name</th>
      <th>Product Price</th>
      <th>Product Image</th>
      <th>Update</th>
    </tr>
  </thead>
  <tbody>
    @foreach($products as $index => $product)
      <tr>
        <th scope="row">{{ $index+1 }}</th>
        <td>{{ $product->proname }}</td>
        <td>{{ $product->proprice }} PKR</td>
        <td>
          <img src="{{ asset($product->proimg) }}" alt="Product Image" width="80">
        </td>
        <td>
          <!-- Update Button -->
          <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#updateModal{{ $product->id }}">
            Update
          </button>
        </td>
      </tr>

      <!-- Modal for Each Product -->
      <div class="modal fade" id="updateModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            
            <div class="modal-header">
              <h5 class="modal-title">Update Product</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
              <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                  <label>Product Name</label>
                  <input type="text" name="proname" class="form-control" value="{{ $product->proname }}">
                </div>

                <div class="mb-3">
                  <label>Product Price</label>
                  <input type="number" name="proprice" class="form-control" value="{{ $product->proprice }}">
                </div>

                <div class="mb-3">
                  <label>Product Image</label>
                  <input type="file" name="proimg" class="form-control">
                  <img src="{{ asset($product->proimg) }}" width="100" class="mt-2">
                </div>

                <button type="submit" class="btn btn-primary">Save Changes</button>
              </form>
            </div>

          </div>
        </div>
      </div>

    @endforeach
  </tbody>
</table>
<!-- delete product  -->
       <table class="table" id="deletepro">
  <thead>
    <h2 class="">Delete Product</h2>
    <tr>
      <th>#</th>
      <th>Product Name</th>
      <th>Product Price</th>
      <th>Product Image</th>
      <th>Delete</th>
    </tr>
  </thead>
<tbody>
  @foreach($products as $index => $product)
    <tr>
      <th scope="row">{{ $index+1 }}</th>
      <td>{{ $product->proname }}</td>
      <td>{{ $product->proprice }} PKR</td>
      <td>
        <img src="{{ asset($product->proimg) }}" alt="Product Image" width="80">
      </td>
      <td>
        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  @endforeach
</tbody>
                
                  </div>
              </div>
            </div>
        </div>
        <!-- content-wrapper ends -->
    @endsection