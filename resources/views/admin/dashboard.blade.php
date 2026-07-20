<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css'>
 <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <script src="{{asset('js/theme.js')}}"></script>
</head>
<body id="pageBody">
    <div class="card shadow">
        <div class="text-center text-info mb-4">
            <h1>ADMIN DASHBOARD</h1>
              <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#logoutModal">LOGOUT</button>

        </div>
        
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
    {{session('success')}}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
<div class="container mt-4">
    <div class="row g-4">
        <div class="col-md-2">
            <div class="card text-white bg-primary shadow">
                <div class="card-body text-center">
                    <h5>Total Students</h5>
                    <h2>{{$totalStudents}}</h2>
</div>
</div>
</div>
<div class="col-md-1">
            <div class="card text-white bg-success shadow">
                <div class="card-body text-center">
                    <h5>CSE</h5>
                    <h2>{{$cseCount}}</h2>
</div>
</div>
</div>
<div class="col-md-1">
            <div class="card text-white bg-info shadow">
                <div class="card-body text-center">
                    <h5>EEE</h5>
                    <h2>{{$eeeCount}}</h2>
</div>
</div>
</div>

<div class="col-md-1">
            <div class="card text-white bg-warning shadow">
                <div class="card-body text-center">
                    <h5>ECE</h5>
                    <h2>{{$eceCount}}</h2>
</div>
</div>
</div>
<div class="col-md-1">
            <div class="card text-white bg-dark shadow">
                <div class="card-body text-center">
                    <h5>IT</h5>
                    <h2>{{$itCount}}</h2>
</div>
</div>
</div>
<div class="col-md-2">
            <div class="card text-white bg-danger shadow">
                <div class="card-body text-center">
                    <h5>MECH</h5>
                    <h2>{{$mechCount}}</h2>
</div>
</div>
</div>
<div class="col-md-2">
            <div class="card text-white bg-secondary shadow">
                <div class="card-body text-center">
                    <h5>CIVIL</h5>
                    <h2>{{$civilCount}}</h2>
</div>
</div>
</div>
<div class="col-md-2">
            <div class="card text-white bg-primary shadow">
                <div class="card-body text-center">
                    <h5>AERO</h5>
                    <h2>{{$aeroCount}}</h2>
</div>
</div>
</div>
</div>
</div>
<br>
 <div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">Search Student</div>
        <div class="card-body">
            <form method="GET" action="{{route('admin.dashboard')}}" class="mb-3">
                @csrf
                <div class="row">
                    <div class="col-md-3">
<input type="text" name="search" class="form-control" placeholder="Search by name or email" aria-label="Search" aria-describedby="button-search" value="{{request('search')}}">
</div>
<div class="col-md-3">
    <select name="course" class="form-select">
        <option value="">All Course</option>
        <option value="ECE" {{ request('course') == 'ECE' ? 'selected' : '' }}>ECE</option>
        <option value="CSE" {{ request('course') == 'CSE' ? 'selected' : '' }}>CSE</option>
        <option value="IT" {{ request('course') == 'IT' ? 'selected' : '' }}>IT</option>
        <option value="EEE" {{ request('course') == 'EEE' ? 'selected' : '' }}>EEE</option>
        <option value="MECH" {{ request('course') == 'MECH' ? 'selected' : '' }}>MECH</option>
        <option value="CIVIL" {{ request('course') == 'CIVIL' ? 'selected' : '' }}>CIVIL</option>
        <option value="AERO" {{ request('course') == 'AERO' ? 'selected' : '' }}>AERO</option>
    </select>
</div>
<div class="col-md-3">
    <select name="sort" class="form-select">
        <option value="">Sort By</option>
        <option value="name_asc" {{request('sort')=='name_asc'?'selected':''}}>Name (A-Z)</option>
        <option value="name_desc" {{request('sort')=='name_desc'?'selected':''}}>Name (Z-A)</option>
        <option value="year" {{request('sort')=='year'?'selected':''}}>Year</option>
        <option value="latest" {{request('sort')=='latest'?'selected':''}}>Latest</option>
</select>
</div>
<div class="col-md-1 d-grid">
    <button class="btn btn-primary" type="submit" id="button-search">Search</button>    
</div>
<div class="col-md-2 d-grid">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Reset</a>
                </div>
                </div>
            </form>
            <div class="card-header bg-primary text-white">
 <h2>Student Details</h2>
 </div>
 <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>PHOTO</th>
                        <th>NAME</th>
                        <th>EMAIL</th>
                        <th>COURSE</th>
                        <th>YEAR</th>
                        <th>DOB</th>
                        <th>PHONE NUMBER</th>
                        <th>ADDRESS</th>
                        <th>EDIT</th>
                        <th>DELETE</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    <tr>
                        <td>
                            @if($student->user->photo)
                            <img src="{{asset('storage/'.$student->user->photo)}}" width="80" height="80" class="rounded-circle">
                            @else
                            <img src="{{asset('/images/default-user.jpg')}}" width="80" height="80" class="rounded-circle">
                            @endif
</td>
                        <td>{{$student->user->name}}</td>
                        <td>{{$student->user->email}}</td>
                        <td>{{$student->course}}</td>
                        <td>{{$student->year}}</td>
                        <td>{{$student->dob}}</td>
                        <td>{{$student->user->phone}}</td>
                        <td>{{$student->user->address}}</td>
                        <td>  
            <form method="GET" action="{{route('update',$student->id)}}">
            @csrf 
            @method('PUT')
            <button type="submit" class="btn btn-warning">Edit</button>
</form>
</td>
<td> <form method="POST" action="{{route('delete',$student->id)}}">
            @csrf 
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you  want to delete this student?')">Delete</button>
</form>
</td>
                    </tr>
                       @endforeach
                </tbody>
            </table>
                  
<div class="d-flex justify-content-center mt-4">
    {{$students->withQueryString()->links()}}
</div>
                   
  <div class="d-flex justify-content-center gap-3 mt-4">               
       <form method="GET" action="{{route('create')}}">
        @csrf 
        <button type="submit" class="btn btn-primary">Add Student</button>
</form>
<a href="{{route('admin.pdf')}}" class="btn btn-danger">Download PDF</a>
<button id="themeToggle" class="btn btn-dark">Dark Mode</button>

      </div>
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
    </body>
</html>