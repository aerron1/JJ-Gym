<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JJ Gym Register</title>
<link href="{{asset ('jjgym.png')}}" rel="icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<section class="vh-100" style="background-color: #c1c5cd;">
  <div class="container-fluid h-custom" style="height: calc(100% - 73px);">
    <div class="row d-flex justify-content-center align-items-center h-100">

      <!-- Logo -->
      <div class="col-md-9 col-lg-6 col-xl-5">
        <img src="{{ asset('jjgym.png') }}" class="img-fluid" alt="JJ Gym Logo">
      </div>

      <!-- Register Form -->
      <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
        <div class="p-5 shadow-lg rounded-4"
             style="background-color: rgba(255, 255, 255, 0.03); border: 1px solid rgba(0, 0, 0, 0.1);">

          <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="d-flex align-items-center my-3">
              <hr style="flex: 1; background: #eee; height: 1px; border: none;">
              <h1 class="text-center fw-bold mb-0" style="font-size: 1.8rem;">Register</h1>
              <hr style="flex: 1; background: #eee; height: 1px; border: none;">
            </div>

            <!-- Name -->
            <div class="form-outline mb-4">
              <input type="text" name="name" id="name" class="form-control form-control-lg"
                placeholder="Enter your full name" value="{{ old('name') }}" required autofocus />
              <label class="form-label" for="name">Full Name</label>
              @error('name')
                <div class="text-danger mt-1 small">{{ $message }}</div>
              @enderror
            </div>

            <!-- Email -->
            <div class="form-outline mb-4">
              <input type="email" name="email" id="email" class="form-control form-control-lg"
                placeholder="Enter a valid email address" value="{{ old('email') }}" required />
              <label class="form-label" for="email">Email address</label>
              @error('email')
                <div class="text-danger mt-1 small">{{ $message }}</div>
              @enderror
            </div>

            <!-- Password -->
            <div class="form-outline mb-3">
              <input type="password" name="password" id="password" class="form-control form-control-lg"
                placeholder="Enter password" required />
              <label class="form-label" for="password">Password</label>
              @error('password')
                <div class="text-danger mt-1 small">{{ $message }}</div>
              @enderror
            </div>

            <!-- Confirm Password -->
            <div class="form-outline mb-4">
              <input type="password" name="password_confirmation" id="password_confirmation"
                class="form-control form-control-lg" placeholder="Confirm password" required />
              <label class="form-label" for="password_confirmation">Confirm Password</label>
              @error('password_confirmation')
                <div class="text-danger mt-1 small">{{ $message }}</div>
              @enderror
            </div>

            <div class="text-center text-lg-start mt-4 pt-2">
              <button type="submit" class="btn btn-primary btn-lg w-100"
                style="padding-left: 2.5rem; padding-right: 2.5rem;">Register</button>
              <p class="small fw-bold mt-2 pt-1 mb-0 text-center">
                Already have an account?
                <a href="{{ route('login') }}" class="link-danger">Login</a>
              </p>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>

  <!-- Footer -->
  <div class="d-flex flex-column flex-md-row text-center text-md-start justify-content-between
              py-2 px-4 px-xl-5 bg-primary" style="position: absolute; bottom: 0; width: 100%;">
    <div class="text-white mb-3 mb-md-0">
      Copyright © {{ date('Y') }} JJ Gym. All rights reserved.
    </div>
    <div>
      <a href="#!" class="text-white me-4"><i class="fab fa-facebook-f"></i></a>
      <a href="#!" class="text-white me-4"><i class="fab fa-twitter"></i></a>
      <a href="#!" class="text-white me-4"><i class="fab fa-google"></i></a>
      <a href="#!" class="text-white"><i class="fab fa-linkedin-in"></i></a>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
