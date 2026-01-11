 <!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
    <style type="text/css">

      .table{
        border: 2px solid white;
        margin: auto;
        width: 70%;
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
            padding: 30px;
        }
    </style>
  </head>
  <body>
    @include('admin.header')

    @include('admin.sidebar')
     
    <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">


          <table style ="table">

          <tr>
                <th class="th_deg">Id</th>
                <th class="th_deg">Name</th>
                <th class="th_deg">Email</th>
                <th class="th_deg">Phone</th>
                <th class="th_deg">Message</th>
                <th class="th_deg">Delete</th>
          </tr>

          @foreach($data as $data)
          <tr>
            <td>{{$data->id}}</td>
            <td>{{$data->name}}</td>
            <td>{{$data->email}}</td>
            <td>{{$data->phone}}</td>
            <td>{{$data->message}}</td>

            <td>

            <a class="btn btn-danger" href="{{url('delete_message',$data->id)}}">Delete</a>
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