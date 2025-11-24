<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banking</title>

    <!-- Liens CSS depuis front_end -->
    <link rel="stylesheet" type="text/css" href="front_end/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="front_end/css/custom.css">
    <link rel="stylesheet" type="text/css" href="front_end/font-awesome/css/font-awesome.min.css">

    <!-- Scripts JS depuis front_end -->
    <script src="front_end/js/jquery-3.2.1.min.js"></script>
    <script src="front_end/js/popper.min.js"></script>
    <script src="front_end/js/bootstrap.min.js"></script>
</head>

<body style="background: url('front_end/images/bg-login2.jpg') no-repeat center center fixed; background-size: cover;">
    <h1 class="alert alert-success rounded-0">
        MCB Bank
        <small class="float-right text-muted" style="font-size: 12pt;">
            <kbd>Presented by: Tariq Fareed</kbd>
        </small>
    </h1>

    <br><br>

    <div id="accordion" role="tablist" class="w-25 float-right shadowBlack" style="margin-right: 222px;">
        <br>
        <h4 class="text-center text-white">Select Your Session</h4>

        <!-- User Login -->
        <div class="card rounded-0">
            <div class="card-header" role="tab" id="headingOne">
                <h5 class="mb-0">
                    <a style="text-decoration: none;" data-toggle="collapse" href="#collapseOne" aria-expanded="true"
                        aria-controls="collapseOne">
                        <button class="btn btn-outline-success btn-block">User Login</button>
                    </a>
                </h5>
            </div>

            <div id="collapseOne" class="collapse" role="tabpanel" aria-labelledby="headingOne" data-parent="#accordion">
                <div class="card-body">
                    <form method="POST" action="{{ route('loginAction') }}">
                        @csrf
                        <input type="hidden" name="role" value="client">
                        <input type="email" name="email" class="form-control" required placeholder="Enter Email">
                        <input type="password" name="password" class="form-control" required placeholder="Enter Password">
                        <button type="submit" class="btn btn-primary btn-block btn-sm my-1">Enter</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Cashier Login -->
        <div class="card rounded-0">
            <div class="card-header" role="tab" id="headingThree">
                <h5 class="mb-0">
                    <a class="collapsed btn btn-outline-success btn-block" data-toggle="collapse" href="#collapseThree"
                        aria-expanded="false" aria-controls="collapseThree">
                        Cashier Login
                    </a>
                </h5>
            </div>

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <ul>
                @foreach ($errors->all() as $error)
                    <li class="alert alert-danger">{{ $error }}</li>
                @endforeach
            </ul>

            <div id="collapseThree" class="collapse" role="tabpanel" aria-labelledby="headingThree" data-parent="#accordion">
                <div class="card-body">
                    <form method="POST" action="{{ route('loginAction') }}">
                        @csrf
                        <input type="hidden" name="role" value="caissier">
                        <input type="email" name="email" class="form-control" required placeholder="Enter Email">
                        <input type="password" name="password" class="form-control" required placeholder="Enter Password">
                        <button type="submit" class="btn btn-primary btn-block btn-sm my-1">Enter</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="text-center my-3">
            <a href="{{ route('register') }}" class="text-white font-weight-bold">Créer un compte</a>
        </div>

    </div>
</body>

</html>
