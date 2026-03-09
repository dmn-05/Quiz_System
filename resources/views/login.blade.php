<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }

        .login-box {
            width: 350px;
            margin: auto;
            margin-top: 120px;
        }
    </style>

</head>

<body>

    <div class="login-box">

        <div class="card shadow p-4">

            <h3 class="text-center mb-4">Login</h3>

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form method="post" action="/login">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" placeholder="Nhập email">
                </div>

                <div class="mb-3">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password" class="form-control" name="password" placeholder="Nhập mật khẩu">
                </div>

                <input type="submit" class="btn btn-primary w-100" value="Đăng nhập">

            </form>

        </div>

    </div>

</body>

</html>
