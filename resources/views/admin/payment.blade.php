<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
    <style type="text/css">
        .table{
            border: 2px solid white;
            margin: auto;
            width: 90%;
            text-align: center;
            margin-top: 40px;

        }
        .th_deg{
            background-color: skyblue;
        }

        tr{
            border: 3px solid white;
        }

        td{
            padding: 10px;
        }

    </style>
  </head>
  <body>
    @include('admin.header')

    @include('admin.sidebar')
      <!-- Sidebar Navigation end-->

      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">

          <table class ="table">
         <h1 style="font-size:50px;font-weight:bold;color:white;padding-left:250px">PAYMENTS</h1>
            <tr>
                <th class="th_deg">ID</th>
                <th class="th_deg">Name</th>
                <th class="th_deg">Email</th>
                <th class="th_deg">Location</th>
                <th class="th_deg">Card Number</th>
                <th class="th_deg">Expire Date</th>
                <th class="th_deg">Cvv</th>
                <th class="th_deg">Delete</th>
               
            </tr>
          
            @foreach($data as $data)
            <tr>
              

                <td>{{$data->id}}</td>
                <td>{{$data->cardName}}</td>
                <td>{{$data->email}}</td>
                <td>{{$data->room_title}}</td>
                <td>{{$data->cardNumber}}</td>
                <td>{{$data->expDate}}</td>
                <td>{{$data->cvv}}</td>
                

                <td>
                  <a onclick ="return confirm('Are you sure?')" class = "btn btn-danger"href="{{url('delete_pay',$data->id)}}">Delete</a>
                </td> 
                

           
            </tr>
            @endforeach


          </table>


          </div>
      </div>
    </div>
            


        @include('admin.footer')
  </body>
</html>