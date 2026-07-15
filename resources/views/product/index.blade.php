@include('adminheader')


<a href="{{ route('product.create') }}" class="btn btn-info">Add Product</a>


<div class="table-responsive">
    <table class="table table-primary">
        <thead>
            <tr>
                <th scope="col">No.</th>
                <th scope="col">Name</th>
                {{-- <th scope="col">Desc</th> --}}
                <th scope="col">Price</th>
                <th scope="col">Discount</th>
                <th scope="col">Pic</th>
                <th scope="col">Category</th>
                {{-- <th scope="col">Dimension</th> --}}
                {{-- <th scope="col">Weight</th> --}}
                {{-- <th scope="col">Color</th> --}}
                <th scope="col">Action</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
            <tr>
                <td>{{$loop->index+1}}</td>
                <td>{{ $item->product_name }}</td>
                {{-- <td>{{ $item->product_desc }}</td> --}}
                <td>{{ $item->product_price }}</td>
                <td>{{ $item->product_discount}}</td>
                <td><img src="{{ $item->product_pic}}" height="100" width="100"/></td>
                <td>{{ $item->category}}</td>
                {{-- <td>{{ $item->dimension}}</td> --}}
                {{-- <td>{{ $item->weight}}</td> --}}
                {{-- <td>{{ $item->color}}</td> --}}

                <td> 

                    <form onsubmit="confirmDelete(event)" class="d-inline" action="{{ route('product.destroy', $item->_id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        
                        <a href="{{ route('product.show', $item->_id) }}" class="btn btn-primary"><i class="fa-solid fa-eye"></i></a>
                        <a href="{{ route('product.edit', $item->_id) }}" class="btn btn-warning"><i class="fa fa-edit"></i></a>
                        <button type="submit" class="btn btn-danger"><i class="fa fa-trash"></i></button>
                        
                    </form>
                </td>
            </tr>
            @endforeach
            
           
        </tbody>
    </table>
</div>


{{ $data->links() }}

<script src="
https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.all.min.js
"></script>

@if (Session::get('success'))
<script>
    Swal.fire({
    icon: "success",
    title: "{{Session::get('success')}}",
    showConfirmButton: false,
    timer: 2500
  });
  </script>
@endif


<script>
    function confirmDelete(event) {
        event.preventDefault();
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                event.target.submit(); // Submit the form after confirmation
            }
        });
    }
</script>

@include('adminfooter')