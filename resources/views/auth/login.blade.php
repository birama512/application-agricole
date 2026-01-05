<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        #conn{
            border: 2px solid white;
            border-radius: 7px;
        }
        body{
            background-image: url('/images/image2.jpg');
            background-position: center;
            background-repeat:no-repeat;
            background-size: cover;
        }
    </style>
</head>
<body>
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="px-5 py-4" id="conn" style="width: 460px; background-color: white;">
            <h4 class="text-center">Connexion</h4>
            <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Email</label>
                <input type="email" class="form-control" id="exampleInputEmail1" width="100px" name="email" value="{{old('email')}}" required autofocus autocomplete="username" />
            </div>

            <div class="mb-3">
                <label class="form-label"  for="exampleInputPassword1">Mot de passe</label>
                <input id="exampleInputPassword1" class="form-control" type="password" name="password" required autocomplete="current-password" />
            </div>
            <div class="form-check mb-3">
                <label for="remember_me" class="form-check-label">Se souvenir de moi</label>
                <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            </div>
            <button class="btn btn-primary">Se connecter</button>
        </form>
        </div>
    </div>
</body>
</html>