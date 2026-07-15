@include('adminheader')

<style>
    .card{
        padding: 42px;
    }
    .col-lg-3{
        margin-right: 22px;
        margin-bottom: 10px;    
    }
    .tr{
        background-color: rgba(255, 0, 43, 0.491);
    }
    .cat{
        background-color: rgba(255, 166, 0, 0.566)
    }
    .pro{
        background-color: rgba(0, 129, 0, 0.409);
    }
    .order{
        background-color: rgba(216, 112, 147, 0.603);
    }
    .users{
        background-color:rgba(255, 0, 179, 0.527);
    }
</style>
<div class="container-fluid">
<h1>Main content</h1>
<div class="panel">
    <div class="row card">
        <div class="col-lg-3 ">
            <div class="hpanel hblue contact-panel contact-panel-cs responsive-mg-b-30 tr">
                <h3>Total revenue</h3>
                <h1><i class="fa-solid fa-dollar-sign" style="float:right"></i></h1>
                <p>{{$r}}</p>
                
            </div>
        </div>
        <div class="col-lg-3 ">
            <div class="hpanel hblue contact-panel contact-panel-cs responsive-mg-b-30 cat">
                <h3>category</h3>
                <h1><i class="fa-solid fa-list" style="float: right"></i></h1>
                <p>{{$c_count}}</p>

            </div>
        </div>
        <div class="col-lg-3 ">
            <div class="hpanel hblue contact-panel contact-panel-cs responsive-mg-b-30 pro">
                <h3>produt</h3>
                <h1><i class="fa-solid fa-kaaba" style="float:right"></i></h1>
                <p>{{$p_count}}</p>
            </div>
        </div>
        <div class="col-lg-3 ">
            <div class="hpanel hblue contact-panel contact-panel-cs responsive-mg-b-30 order">
                <h3>orders</h3>
                <h1><i class="fa-solid fa-cart-shopping" style="float: right"></i></h1>
                <p>{{$o_count}}</p>
            </div>
        </div>
        <div class="col-lg-3 ">
            <div class="hpanel hblue contact-panel contact-panel-cs responsive-mg-b-30 users">
                <h3>Users</h3>
                <h1><i class="fa-regular fa-user" style="float: right"></i></h1>
                <p>{{$u_count}}</p>
            </div>
        </div>
    </div>

</div>

<h1>Recent Orders</h1>
<hr>
<table class="table table-striped col-6" >
    <thead>
       
        <tr>
            <th>Sr No.</th>
            <th>Username</th>
            <th>Pic</th>
            <th>Product name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total amount</th>

        </tr>
      
        
    </thead>
    <tbody>

        @foreach ($orders as $item)
        <tr>
            <td>{{$loop->index+1}}</td>
            <td>{{$item->username}}</td>
            <td><img src="{{$item->ppic}}" height="50" width="50" alt=""></td>
            <td>{{$item->pname}}</td>
            <td>{{$item->price}}</td>
            <td>{{$item->qty}}</td>
            <td>{{$item->total}}</td>
        
        
        
        </tr>
        @endforeach

    </tbody>
</table>
</div>
@include('adminfooter')