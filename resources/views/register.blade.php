<!DOCTYPE html>
<head>
 <title>Register</title>
</head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
 <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <script src="{{asset('js/theme.js')}}"></script>

<body id="pageBody">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            
    <h1>STUDENT REGISTER</h1>
</div>
<div class="card-body">
    <form method="POST" action="{{route('student.register')}}">
        @csrf 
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

        <button type="submit" class="btn btn-primary">REGISTER</button>
</form>
<br>
<button id="themeToggle" class="btn btn-dark">Dark Mode</button>

</div>
</div>
</body>
</html>