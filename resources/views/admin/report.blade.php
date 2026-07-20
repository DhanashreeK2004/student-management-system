<!DOCTYPE html>
<html>
    <title>Student Report</title>
    <style>
        body{
            font-family:DejaVu Sans;
        }
        h2{
            text-align:center;
        }
        table{
            width:100%;border-collapse:collapse;
        }
        th,td{border:1px solid black;padding:8px;text-align:left;}
        td{padding:8px;}
        th{background:#0d6efd;color:white;padding:10px;}
        </style>
       
    
        </head>
        <body>
            <h2>Student Management Report</h2>
            <table>
                <thead>
                    <tr>
                        <th>S.NO</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Phone</th>
</tr>
</thead>
<tbody>
    @foreach($students as $student)
    <tr>
        <td>{{$loop->iteration}}</td>
        <td>
            @if($student->user->photo)
            <img src="{{public_path('storage/'.$student->user->photo)}}" width="45" height="45">
            @else
            <img src="{{public_path('/images/default-user.jpg')}}" width="45" height="45">
                            @endif
</td>
        <td>{{$student->user->name}}</td>
             <td>{{$student->user->email}}</td>
                  <td>{{$student->course}}</td>
                       <td>{{$student->year}}</td>
                            <td>{{$student->user->phone}}</td>
</tr>
@endforeach
</tbody>
</table>
<br>
<h4>Total Students:{{$students->count()}}</h4>
</body>
</html>