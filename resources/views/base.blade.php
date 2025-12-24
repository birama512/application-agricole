<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .navbar .dropdown:hover > .dropdown-menu {
        display: block;
        margin-top: 0;
        }

        /* Empêcher le clic de fermer le menu */
        .navbar .dropdown-toggle::after {
        pointer-events: none;
        }

        /* Transition douce */
        .navbar .dropdown-menu {
            transition: all 0.2s ease-in-out;
        }
    </style>
</head>
<body>
    <header>
        @include('header')
    </header>
    <main class="container mt-5">
        @yield('contenu')
    </main>
    <footer>
        @include('footer')
    </footer>
</body>
</html>