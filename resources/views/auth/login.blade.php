<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign In — TaskFlow</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="{{ asset('css/taskflow.css') }}" rel="stylesheet">
</head>
<body class="tf-body d-flex align-items-center min-vh-100 py-5">
<div class="container">
  <div class="row justify-content-center align-items-center g-5">
    <div class="col-lg-6">
      <div class="d-flex align-items-center gap-2 mb-4">
        <span class="tf-brand-icon bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center fw-bold">T</span>
        <span class="fw-bold fs-4">TaskFlow</span>
      </div>
      <h1 class="display-6 fw-bold mb-3">Keep every project, sprint, and deadline aligned.</h1>
      <p class="text-muted">Manage projects, Kanban tasks, team assignments, deadline alerts, and role-based permissions powered by Laravel and MySQL.</p>
    </div>
    <div class="col-lg-5">
      <div class="card border rounded-4 p-4">
        <div class="card-body">
          <h2 class="h4 fw-bold mb-1">Sign in</h2>
          <p class="text-muted small mb-4">Access your team workspace.</p>

          @if($errors->any())
            <div class="alert alert-danger small">{{ $errors->first() }}</div>
          @endif

          <form method="POST" action="{{ url('/login') }}" class="vstack gap-3">
            @csrf
            <div>
              <label class="form-label small fw-medium">Email address</label>
              <input type="email" name="email" value="{{ old('email') }}" required class="form-control">
            </div>
            <div>
              <label class="form-label small fw-medium">Password</label>
              <input type="password" name="password" required class="form-control">
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="remember" id="remember">
              <label class="form-check-label small" for="remember">Keep me signed in</label>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-medium">Sign In</button>
          </form>

          <hr class="my-4">
          <p class="small text-muted mb-0 text-center">
            New to TaskFlow? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Create an account</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
