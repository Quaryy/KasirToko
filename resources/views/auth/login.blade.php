<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} | Login</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="/adminlte/dist/css/adminlte.min.css?v=3.2.0">
    <style>
        .strength {
            font-size: 12px;
            margin-top: 5px;
        }
        .weak { color: red; }
        .medium { color: orange; }
        .strong { color: green; }
    </style>
</head>

<body class="login-page">
    <div class="login-box">
        <div class="login-logo">
            <a href="/"><b>Madu</b>Jaya</a>
        </div>
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Masuk untuk memulai sesi Anda</p>
                <form action="/login" method="post">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" placeholder="Username">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                    </div>
                    @error('username')
                        <div class="d-block invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                    <!-- Password Input -->
                    <div class="input-group mt-3">
                        <input type="text" id="password" name="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            placeholder="Password" oninput="maskPassword(this)" data-real="">
                        <div class="input-group-text" style="cursor:pointer;" onclick="togglePassword()">
                            <span id="toggleIcon" class="fas fa-eye"></span>
                        </div>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                    @error('password')
                        <div class="d-block invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                    <div id="strengthMessage" class="strength"></div>

                    <div class="row mt-3">
                        <div class="col-8">
                            <div class="icheck-primary">
                                <input type="checkbox" name="remember" id="remember">
                                <label for="remember">
                                    Ingatkan saya
                                </label>
                            </div>
                        </div>
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="/adminlte/plugins/jquery/jquery.min.js"></script>
    <script src="/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/adminlte/dist/js/adminlte.min.js?v=3.2.0"></script>

    <script>
    function togglePassword() {
        const pass = document.getElementById("password");
        const icon = document.getElementById("toggleIcon");
        if (pass.type === "password") {
            pass.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            pass.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }
</script>
<script>
function maskPassword(input) {
    let realValue = input.dataset.real || "";

    if (input.value.length > realValue.length) {
        realValue += input.value.slice(realValue.length);
    } else {
        realValue = realValue.slice(0, input.value.length);
    }
    input.dataset.real = realValue;

    // tampilkan # sesuai panjang password
    input.value = "*".repeat(realValue.length);
}

function togglePassword() {
    const pass = document.getElementById("password");
    const icon = document.getElementById("toggleIcon");
    const realValue = pass.dataset.real || "";

    if (pass.dataset.show === "true") {
        // balik ke #
        pass.value = "*".repeat(realValue.length);
        pass.dataset.show = "false";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    } else {
        // tampilkan asli
        pass.value = realValue;
        pass.dataset.show = "true";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    }
}

// sebelum submit, isi value dengan password asli
document.querySelector("form").addEventListener("submit", function() {
    let passInput = document.getElementById("password");
    passInput.value = passInput.dataset.real || "";
});
</script>
</body>
</html>