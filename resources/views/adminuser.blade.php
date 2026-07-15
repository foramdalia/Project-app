@include('adminheader')
<h1>All Users</h1>
<hr>

    <table class="table table-responsive">
        <thead>
            <th>Srno</th>
            <th>username</th>
            <th>email</th>
            <th>fullname</th>
            <th>mobileno</th>
        </thead>
        <tbody>
            @foreach ($data as $item)
            <tr>
                <td>{{$loop->index+1}}</td>
                <td>{{$item->username}}</td>
                <td>{{$item->email}}</td>
                <td>{{$item->fullname}}</td>
                <td>{{$item->mobileno}}</td>
            </tr>
            @endforeach
            

        </tbody>
    </table>

    @include('adminfooter')
    

