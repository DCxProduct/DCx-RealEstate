<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Login | {{ config('app.name') }}</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('main/css/style.css') }}" media="all">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .wrapper {
            width: 100%;
            position: absolute;
            background: linear-gradient(45deg,#F17C58, #E94584, #24AADB , #27DBB1,#FFDC18, #FF3706);
            background-size: 600% 100%;
            animation: gradient 16s linear infinite;
            animation-direction: alternate;
        }
        @keyframes gradient {
            0% {background-position: 0%}
            100% {background-position: 100%}
        }
        a {
            text-decoration: none;
        }
        .login-page {
            width: 100%;
            height: 100vh;
            display: inline-block;
            display: flex;
            align-items: center;
        }
        .form-right i {
            font-size: 100px;
        }
    </style>
    <script src="{{ asset('main/vendor/jquery.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" ></script>
</head>
<body>
    @if (session()->has('error'))
      <script type="text/javascript">toastr.error('{{ session("error") }}');</script>
    @endif
    @if (session()->has('success'))
      <script type="text/javascript">toastr.success('{{ session("success") }}');</script>
    @endif
    @if ($errors->any())
      @foreach ($errors->all() as $error)
        <script type="text/javascript">toastr.error('{{ $error }}');</script>
      @endforeach
    @endif
    <div class="wrapper">
        <div class="login-page">
            <div class="container">
                <div class="row">
                    <div class="col-lg-10 offset-lg-1">
                        <div class="bg-white shadow rounded">
                            <div class="row">
                                <div class="col-md-7 pe-0">
                                    <div class="form-left h-100 py-5 px-5">
                                        <form method="post" action="{{ route('auth.verify-admin') }}" class="row g-4">
                                            @csrf
                                                <div class="col-12">
                                                    <label>Username<span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <div class="input-group-text"><i class="bi bi-person-fill"></i></div>
                                                        <input name="email" value="{{ old('email') }}" type="email" class="form-control" placeholder="Enter Email">
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <label>Password<span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <div class="input-group-text"><i class="bi bi-lock-fill"></i></div>
                                                        <input name="password" type="password" class="form-control" placeholder="Enter Password">
                                                    </div>
                                                </div>
                                                <div class="input-group">
                                                    <label for="remember">Keep me logged in&nbsp;&nbsp;</label>
                                                    <input name="remember" type="checkbox" value="remember" id="remember">
                                                </div>
                                                <div class="d-grid">
                                                    <button type="submit" class="btn btn-primary btn-block px-4">login</button>
                                                </div>
                                                
                                                <div class="col-sm-6">
                                                    <a href="#" class="text-primary">Forgot Password?</a>
                                                </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-md-5 ps-0 d-none d-md-block">
                                    <div class="form-right h-100 bg-primary text-white text-center p-5">
                                        <div class="mt-5 pt-5">&nbsp;</div>
                                        <i class="fa-thin fa-user mt-5"></i>
                                        <h2 class="fs-1 text-white">Welcome Back Admin!!!</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>