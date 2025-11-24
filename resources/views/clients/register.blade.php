*<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - MCB Bank</title>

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
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <h4>Créer un compte</h4>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li class="alert alert-danger"> {{ $error }} </li>
                        @endforeach
                    </ul>

                    <div class="card-body">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="form-group">
                                <label for="name">Nom complet</label>
                                <input type="text" id="name" name="name" class="form-control" required
                                    placeholder="Entrez votre nom complet">
                            </div>

                            <div class="form-group">
                                <label for="email">Adresse email</label>
                                <input type="email" id="email" name="email" class="form-control" required
                                    placeholder="Entrez votre email">
                            </div>

                            <div class="form-group">
                                <label for="password">Mot de passe</label>
                                <input type="password" id="password" name="password" class="form-control" required
                                    placeholder="Entrez un mot de passe">
                            </div>

                            <div class="form-group">
                                <label for="role">Rôle</label>
                                <select id="role" name="role" class="form-control" required>
                                    <option value="" disabled selected>Choisissez un rôle</option>
                                    <option value="caissier">caissier</option>
                                    <option value="client">client</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success btn-block">S'inscrire</button>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <a href="{{ route('login') }}" class="text-success font-weight-bold">← Retour à la connexion</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
