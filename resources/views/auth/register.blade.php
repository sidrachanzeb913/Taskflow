<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register — TaskFlow</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="{{ asset('css/taskflow.css') }}" rel="stylesheet">
</head>
<body class="tf-body d-flex align-items-center min-vh-100 py-5">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card border rounded-4 p-4">
        <div class="card-body">
          <h1 class="h4 fw-bold mb-1">Create your account</h1>
          <p class="text-muted small mb-4">The first registered account automatically becomes Workspace Admin.</p>

          @if($errors->any())
            <div class="alert alert-danger small">
              <ul class="mb-0 ps-3">
                @foreach($errors->all() as $err)
                  <li>{{ $err }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form method="POST" action="{{ url('/register') }}" class="vstack gap-3">
            @csrf
            <div>
              <label class="form-label small fw-medium">Full Name</label>
              <input type="text" name="name" value="{{ old('name') }}" required class="form-control">
            </div>
            <div>
              <label class="form-label small fw-medium">Email Address</label>
              <input type="email" name="email" value="{{ old('email') }}" required class="form-control">
            </div>
            <div>
              <label class="form-label small fw-medium">Job Title</label>
              <input type="text" name="title" value="{{ old('title', 'Product Lead') }}" required class="form-control">
            </div>
            <div>
              <label class="form-label small fw-medium">Password (min 8 characters)</label>
              <input type="password" name="password" required minlength="8" class="form-control">
            </div>
            <div>
              <label class="form-label small fw-medium">Confirm Password</label>
              <input type="password" name="password_confirmation" required minlength="8" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-medium">Register Account</button>
          </form>

          <hr class="my-4">
          <p class="small text-muted mb-0 text-center">
            Already registered? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Sign in</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
