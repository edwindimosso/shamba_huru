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
         
            <tr>
                <th class="th_deg">Location</th>
                <th class="th_deg">Description</th>
                <th class="th_deg">Price</th>
                <th class="th_deg">Available</th>
                <th class="th_deg">From Sensor</th>
               
                <th class="th_deg">Image</th>
                <th class="th_deg">Delete</th>
                <th class="th_deg">Update</th>
            </tr>
          
            @foreach($data as $data)
            <tr>
              

                <td>{{$data->room_title}}</td>
                <td>{!! Str:: limit ($data->description,100)!!}</td>
                <td>{{$data->price}} Tz shillings</td>
                <td>{{$data->wifi}}</td>
                <td>{{$data->moisture_status}}</td>
                
                <td>
                    <img width= "100"src="room/{{$data->image}}" alt="">
                </td>

                <td>
                  <a onclick ="return confirm('Are you sure?')" class = "btn btn-danger"href="{{url('delete_room',$data->id)}}">Delete</a>
                </td> 
                <td>
                  <a class = "btn btn-warning" href="{{url('update_farm',$data->id)}}">Update</a>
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