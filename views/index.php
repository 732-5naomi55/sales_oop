<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css">
    
  </head>
  <body class=bg-light>
    <div style="height: 100vh">
      <div class="row h-100 m-0">
        <div class="card w-25 my-auto mx-auto">
          <div class="card-header bg-white border-0 py-3">
            <h1 class="text-center text-primary">LOGIN<i class="fa-solid text-primary fa-right-to-bracket"></i></h1>

          </div>
          <div class="card-body">
            <form action="../actions/login.php" method="post">
              <div class="row">
                <div class="col-4">
                  <label for="" class="Username">Username</label>
                </div>
                 <div class="col-8">
              <input type="text" name="username" placeholder="Username" class="form-control mb-2" required autofocus>
                 </div>
                <div class="col-4">
                  <label for="" class="Password">Password</label>
                </div>
                <div class="col-8">
              <input type="password" name="password" placeholder="Password" class="form-control mb-5">
                </div>
              <button type="submit" class="btn btn-primary w-100">Login</button>
              </div>
            </form>

              <p class="text-center mt-3 small">
  <a href="register.php">
    <button type="button" class="btn btn-danger">Create an Account</button>
  </a>
</p>
          </div>
        </div>
      </div>
    </div>
  


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
  </body>
</html>
