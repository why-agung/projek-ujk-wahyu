<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Laundry Sepatu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            height: 100vh;
        }
        .login-card {
            border-radius: 20px;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card login-card shadow p-4" style="width: 400px;">

        <div class="text-center mb-3">
            <h3>👟 Laundry Sepatu</h3>
            <p class="text-muted">Silakan login</p>
        </div>

        <!-- ERROR -->
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- FORM -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required autofocus>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            
            <input type="checkbox" onclick="togglePassword()"> Tampilkan Password

            <script>
            function togglePassword() {
                let x = document.querySelector('input[name="password"]');
                x.type = x.type === "password" ? "text" : "password";
            }
            </script>

            <div class="d-grid">
                <button class="btn btn-primary">Login</button>
            </div>
        </form>

    </div>
</div>

</body>
</html>