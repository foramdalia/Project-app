@include('adminheader')
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.min.css" rel="stylesheet">

<div class="analytics-sparkle-area">
    <div class="container-fluid">
        <a href="{{ route('category.create') }}" class="btn btn-primary mb-5"><i class="fa-solid fa-circle-plus"></i> Add Category</a>
        <div class="table-responsive">
            <table class="table table-primary">
                <thead>
                    <tr>
                        <th scope="col">Sr. No.</th>
                        <th scope="col">Category Name</th>
                        <th scope="col">Category Pic</th>
                        <th scope="col">Operation</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                        @php
                            $imagePath = public_path('img/' . $item->category_pic);
                            if (file_exists($imagePath)) {
                                $src = asset('img/' . $item->category_pic);
                            } else {
                                $src = asset('img/no_image.jpg');
                            }
                        @endphp

                        <tr class="">
                            <td scope="row">{{ $loop->index + 1 }}</td>
                            <td>{{ $item->category_name }}</td>
                            @if (file_exists(public_path($item->category_pic)))
                                <td><img src="{{ $item->category_pic }}" height="100" width="100" alt="/img/no_image.jpg">
                                </td>
                            @else
                                <td><img src="/img/no_image.jpg" height="100" width="100" alt=""></td>
                            @endif
                            <td>
                                
                               
                                <form onsubmit="confirmDelete(event)" class="d-inline" action="{{ route('category.destroy', $item->_id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"><i class="fa fa-trash"></i></button>
                                    <a href="{{ route('category.edit', $item->_id) }}" class="btn btn-warning"><i class="fa fa-edit"></i></a>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $data->links() }}
        </div>
    </div>
</div>

@if (Session::get('success'))
    <div class="alert alert-success" role="alert">
        {{ Session::get('success') }}
    </div>
@endif

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.all.min.js"></script>
<script>
    function confirmDelete(event) {
        event.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                event.target.submit();  // Submit the form after confirmation
            }
        });
    }
</script>

@include('adminfooter')
..