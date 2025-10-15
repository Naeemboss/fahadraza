
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-6 mt-3">
                    <h3>Welcome{{Auth::user()->name}}</h3>
                    {{-- {{Auth::user()}} --}}
                 </div>
     </div>

 <div class="row">
    <div class="col-6">
      <a href="{{route('inner')}}" class="btn btn-primary">Go to Inner Page</a>
      <a href="{{route('logout')}}" class="btn btn-danger">Logout</a>  
     </div>
 </div>

</div>
</body>
</html>