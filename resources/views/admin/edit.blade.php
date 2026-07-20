<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
   <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <script src="{{asset('js/theme.js')}}"></script>
     
</head>
<body id="pageBody">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h1>EDIT STUDENT</h1>
        </div>
        <div class="card-body">
    <form method="POST" action="{{route('admin.update',$student->id)}}" enctype="multipart/form-data">
        @csrf 
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Current Photo</label>
            <br>
            @if($student->user->photo)
            <img src="{{asset('storage/'.$student->user->photo)}}" class="rounded-circle mb-2" width="100" height="100">
            @else<p>No photo uploaded.</p>
        
            @endif
</div>
<div class="mb-3">
    <label class="form-label">
        Upload New Photo</label>
        <input type="file" name="photo" class="form-control">
</div>
        <label>NAME:</label>
        <input type="text" name="name" value="{{$student->user->name}}" class="form-control">
        <br></br>
         <label>EMAIL:</label>
        <input type="email" name="email" value="{{$student->user->email}}" class="form-control">
        <br></br>
        <label>COURSE:</label>
        <input type="text" name="course" value="{{$student->course}}" class="form-control">
        <br></br>
        <label>YEAR:</label>
        <input type="text" name="year" value="{{$student->year}}" class="form-control">
        <br></br>
        <label>DOB:</label>
        <input type="text" name="dob" value="{{$student->dob}}" class="form-control">
        <br></br>
        <label>PHONE NUMBER:</label>
        <input type="string" name="phone" value="{{$student->user->phone}}" class="form-control">
        <br></br>
        <label>ADDRESS:</label>
        <input type="string" name="address" value="{{$student->user->address}}" class="form-control">
        <br></br>

        <button type="submit" class="btn btn-primary">EDIT STUDENT</button>
    </form>
    
       <hr>
<form method="GET" action="{{route('admin.dashboard')}}">
    @csrf 
    <button type="submit" class="btn btn-secondary">Back to dashboard</button>
</form>
<br>
<button id="themeToggle" class="btn btn-dark">Dark Mode</button>

</div>
</div>
</body>
</html>