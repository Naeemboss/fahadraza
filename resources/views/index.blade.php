<!DOCTYPE html>
<html>
<head>
    <title>Home - Hotel Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="text-center">
        <h1>Welcome to the Hotel Management System</h1>
        <p class="lead">Please log in or register to continue.</p>
        <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
        <a href="{{ route('register') }}" class="btn btn-success">Register</a>
    </div>
</div>
</body>
</html>

