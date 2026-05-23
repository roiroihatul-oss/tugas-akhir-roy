<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Login - Sinau Aksara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-secondary d-flex align-items-center" style="min-height: 100vh;">
    <div class="container"><div class="row justify-content-center"><div class="col-md-4">
        <div class="card p-4 shadow-lg">
            <h3 class="text-center fw-bold mb-4">Login Admin</h3>
            @if($errors->has('loginError')) <div class="alert alert-danger p-2 text-center small">{{ $errors->first('loginError') }}</div> @endif
            <form action="{{ route('login.process') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small">Email</label>
                    <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small">Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold">Masuk</button>
            </form>
        </div>
    </div></div></div>
</body>
</html>