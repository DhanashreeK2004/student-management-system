<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard</title>
</head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
 <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <script src="{{asset('js/theme.js')}}"></script>

<body id="pageBody">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h1>STUDENT DASHBOARD</h1>
        </div>
        <div class="card-body">
            <h2>Welcome {{Auth::user()->name}}</h2>

                            @if($student->user->photo)
                            <img src="{{asset('storage/'.$student->user->photo)}}" width="160" height="160" class="rounded-circle">
                            @else
                            <img src="{{asset('/images/default-user.jpg')}}" width="160" height="160" class="rounded-circle">
                            @endif
            <table class="table table-bordered">
                <thead>
                    <tr>
                        
                        <th>NAME</th>
                        <th>EMAIL</th>
                        <th>COURSE</th>
                        <th>YEAR</th>
                        <th>DOB</th>
                        <th>PHONE NUMBER</th>
                        <th>ADDRESS</th>
                    </tr>
                </thead>
                <tbody>
            
                    <tr>
                        <td>{{$student->user->name}}</td>
                        <td>{{$student->user->email}}</td>
                        <td>{{$student->course}}</td>
                        <td>{{$student->year}}</td>
                        <td>{{$student->dob}}</td>
                        <td>{{$student->user->phone}}</td>
                        <td>{{$student->user->address}}</td>
                    </tr>
                    
                </tbody>
            </table>
             <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#logoutModal">LOGOUT</button>
</div>
    </div>
    <div class="modal fade" id="logoutModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Logout</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">Are you sure you want to logout?</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    <form method="POST" action="{{route('logout')}}">
        @csrf 
        <button type="submit" class="btn btn-danger">Yes, Logout</button>
</form>

</div>
</div>
</div>
</div>
<br>
<button id="themeToggle" class="btn btn-dark">Dark Mode</button>

</body>
</html>