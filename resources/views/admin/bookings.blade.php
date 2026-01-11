<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
    <style type="text/css">
        .table_deg{
            border: 2px solid white;
            margin: auto;
            width: 100%;
            text-align: center;
            margin-top: 40px;
        }

        .th_deg{
            background-color: skyblue;
            padding : 1px;
        }

        tr{
            border: 3px solid white;
        }

        td{
            padding: 1px;
        }

    </style>
  </head>
  <body>
    @include('admin.header')

    @include('admin.sidebar')
      <!-- Sidebar Navigation end-->
      <div style="width 100%" class="page-content">
        <div class="page-header">
          <div class="container-fluid">


          <table class ="table_deg">
         
         <tr>
             <th class="th_deg">Farm ID</th>
             <th class="th_deg">Customer name</th>
             <th class="th_deg">Email</th>
             <th class="th_deg">Phone</th>
             <th class="th_deg">Visiting Date</th>
             <th class="th_deg">Price</th>
             <th class="th_deg">Location</th>
             <th class="th_deg">Farm Image</th>
             <th class="th_deg">status</th>
             <th class="th_deg">Delete</th>
             <th class="th_deg">Status Update</th>

            
         </tr>
       
       
        
           @foreach($data as $data)
           <tr>
             <td>{{$data->room_id}}</td>
             <td>{{$data->name}}</td>
             <td>{{$data->email}}</td>
             <td>{{$data->phone}}</td>
             <td>{{$data->start_date}}</td>
             <td>{{$data->room?->price}}</td>
             <td>{{$data->room?->room_title}}</td>
             <td>
                <img style="width:200!important" src="/room/{{($data->room?->image)}}" alt="">
            </td>

            
       
            <td>
                @if($data->status == 'Approved')
              <span style="color: skyblue;">Approved</span>
              @endif

              @if($data->status == 'rejected')
              <span style="color: red;">rejected</span>
              @endif

              @if($data->status == 'waiting')
              <span style="color: yellow;">waiting</span>
              @endif
             </td>
             <td>
                <a onclick= "return confirm('Are You Sure?');" class="btn btn-danger"href="{{url('delete_booking',$data->id)}}">Delete</a>

             </td>
             <td>
                <span style="padding-buttom: 10px;">
                <a class="btn btn-success" 
                href="{{url('approve_book',$data->id)}}">Approved</a>
                </span>
                <a class= "btn btn-warning" href="{{url('reject_book',$data->id)}}">Rejected</a>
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