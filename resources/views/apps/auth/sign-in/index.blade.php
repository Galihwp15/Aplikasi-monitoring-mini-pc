<!doctype html>
<html lang="en">

<head>
    <title>
        Real Time Monitoring - Login Website
    </title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" href="{{ url('/login-page') }}/css/style.css">

</head>

<body>
    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 text-center mb-5">
                    <h2 class="heading-section">
                        Login Web Monitoring
                    </h2>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    @if (session("success"))
                    <div class="alert alert-success" role="alert">
                        <strong>Berhasil</strong>, {{ session("success") }}
                    </div>
                    @elseif(session("error"))
                    <div class="alert alert-danger" role="alert">
                        <strong>Gagal</strong>, {{ session("error") }}
                    </div>
                    @endif
                    <div class="login-wrap p-4 p-md-5">
                        <div class="icon d-flex align-items-center justify-content-center">
                            <span class="fa fa-user-o"></span>
                        </div>
                        <h3 class="text-center mb-4">Silahkan Login Terlebih Dahulu</h3>
                        <form action="{{ url('/apps/auth/sign-in') }}" class="login-form" method="POST">
                            @csrf
                            <div class="form-group">
                                <input type="text" name="username" class="form-control rounded-left"
                                    placeholder="Username" required>
                            </div>
                            <div class="form-group d-flex">
                                <input type="password" name="password" class="form-control rounded-left"
                                    placeholder="Password" required>
                            </div>
                            <div class="form-group d-flex justify-content-end">
                                <a href="{{ url('/lupa-password') }}">Lupa Password</a>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary rounded submit p-3 px-5">
                                    SIGN IN
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="{{ url('/login-page') }}/js/jquery.min.js"></script>
    <script src="{{ url('/login-page') }}/js/popper.js"></script>
    <script src="{{ url('/login-page') }}/js/bootstrap.min.js"></script>
    <script src="{{ url('/login-page') }}/js/main.js"></script>

</body>

</html>
