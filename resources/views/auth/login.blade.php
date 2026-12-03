<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — LE MARCHÉ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #F4F1EA;
            color: #23261F;
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-box {
            width: 100%;
            max-width: 440px;
            background-color: #EBE6DC;
            border: 1px solid #D8D1C3;
            padding: 44px 38px;
        }
        .brand-logo {
            font-family: 'Playfair Display', serif;
            letter-spacing: 0.2em;
            font-size: 1.5rem;
            font-weight: 700;
            color: #566246;
        }
        .form-control {
            background-color: #FAF8F5;
            border: 1px solid #D8D1C3;
            border-radius: 0;
            padding: 11px 14px;
        }
        .form-control:focus {
            border-color: #566246;
            box-shadow: none;
        }
        .btn-olive {
            background-color: #566246;
            color: #FFFFFF;
            border-radius: 0;
            padding: 12px;
            font-size: 0.78rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            font-weight: 600;
        }
        .btn-olive:hover {
            background-color: #434D36;
            color: #FFFFFF;
        }
        .micro-label {
            font-size: 0.7rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #6C7065;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <div class="text-center mb-4">
            <div class="brand-logo">LE MARCHÉ</div>
            <div class="micro-label mt-1">Portal Administrasi Toko</div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger rounded-0 py-2 px-3 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="micro-label mb-2">Email Administrator</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', 'admin@lemarche.id') }}" required autofocus>
            </div>

            <div class="mb-4">
                <label for="password" class="micro-label mb-2">Kata Sandi</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-olive w-100">Masuk ke Dashboard</button>
        </form>
    </div>

</body>
</html>