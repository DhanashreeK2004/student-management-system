<!DOCTYPE html>
<html lang="en">
<head>
     <title>Login</title>
</head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>  
 <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <script src="{{asset('js/theme.js')}}"></script>

<body id="pageBody">
  <div class="card shadow">
        <div class="card-header bg-primary text-white">
            
    <h1>STUDENT LOGIN</h1>
  </div>
  <div class="card-body">
    <form method="POST" action="{{route('student.login')}}">
      @csrf
      <label>EMAIL:</label>
      <input type="email" name="email" placeholder="Enter email.." class="form-control">
    <br></br>
    <label>PASSWORD:</label>
    <input type="password" name="password" placeholder="Enter password.." class="form-control">
    <br></br>
    <button type="submit" class="btn btn-primary">LOGIN</button>
</form>
<br>
<button id="themeToggle" class="btn btn-dark">Dark Mode</button>

</body>
</html>