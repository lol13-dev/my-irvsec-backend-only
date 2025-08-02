<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Powered by IrvSec</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset ('backend/css-for-login/style.css') }}">

    <!-- Font -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
    </style>

    <!-- FONT AWESOME CONNECTOR -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>
    <div class="bg-irvsec">
        <div class="container">
            <div class="row">
                <div class="col text-center">
                    <h1>Powered by <strong>IrvSec</strong></h1>
                    <div class="login-cards">
                        <div class="card" style="width: 21rem;">
                            <div class="card-body">
                                @if ($errors->has('login'))
                                <div class="alert alert-danger" role="alert">
                                    {{ $errors->first('login') }}
                                </div>
                                @endif
                                <h5 class="admin-descriptions">Welcome to IrvSec (For Admin)</h5>
                                <form method="POST" action="{{ route ('backend.auth.login') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label">Admin Email</label>
                                        <input type="email" name="email" class="form-control @error ('email') is-invalid @enderror" id="exampleInputEmail" name="email" value="{{ old ('email') }}" aria-describedby="emailHelp" required>
                                        @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="exampleInputPassword1" class="form-label">Admin Password</label>
                                        <input type="password" name="password" class="form-control" @error ('password') @enderror id="exampleInputPassword1" name="password" value="{{ old ('password') }}" required>
                                        @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <button type="submit" class="btn btn-primary">Login</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="warning-descriptions mt-4">
                    <div class="col">
                        <h5><i class="fa-solid fa-triangle-exclamation"></i>This login is restricted to <strong>IrvSec Administrators</strong>. If you are not an admin, you cannot log in.</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>