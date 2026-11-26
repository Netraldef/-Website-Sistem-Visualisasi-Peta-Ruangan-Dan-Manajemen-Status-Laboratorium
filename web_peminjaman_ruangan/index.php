<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Ruangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/png" href="img/ums.png">
</head>
<body class="bg-light">
    <div class="container login-container">
        <div class="card shadow border-0">
            <div class="card-body p-5">
                <h3 class="text-center fw-bold mb-4">LOGIN</h3>
                <form action="proses_login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username (NIM/NIP)</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan NIM/NIP" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="********" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 navbar-custom border-0 shadow">Masuk</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>