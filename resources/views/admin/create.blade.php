<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <script src="{{asset('js/theme.js')}}"></script>
</head>
<body id="pageBody">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h1>ADD STUDENT</h1>
        </div>
        <div class="card-body">
    <form method="POST" action="{{route('admin.create')}}" enctype="multipart/form-data">
        @csrf 
        <div class="mb-3">
            <label class="form-label">Profile Photo</label>
            <input type="file" name="photo" class="form-control">
</div>
        <label>NAME:</label>
        <input type="text" name="name" placeholder="Enter name.." class="form-control">
        <br></br>
         <label>EMAIL:</label>
        <input type="email" name="email" placeholder="Enter email.." class="form-control">
        <br></br>
         <label>PASSWORD:</label>
        <input type="password" name="password" placeholder="Enter password.." class="form-control">
        <br></br>
        <label>COURSE:</label>
        <input type="text" name="course" placeholder="Enter course.." class="form-control">
        <br></br>
        <label>YEAR:</label>
        <input type="text" name="year" placeholder="Enter year.." class="form-control">
        <br></br>
        <label>DOB:</label>
        <input type="text" name="dob" placeholder="YYYY-MM-DD" class="form-control">
        <br></br>
        <label>PHONE NUMBER:</label>
        <input type="string" name="phone" placeholder="Enter phone number.." class="form-control">
        <br></br>
        <label>ADDRESS:</label>
        <input type="string" name="address" placeholder="Enter address.." class="form-control">
        <br></br>

        <button type="submit" class="btn btn-primary">ADD STUDENT</button>
</form>
<hr>
<form method="GET" action="{{route('admin.dashboard')}}">
    @csrf 
    <button type="submit" class="btn btn-secondary">Back to dashboard</button>
</form>
<br>
<button id="themeToggle" class="btn btn-dark">Dark Mode</button>

</body>
</html>