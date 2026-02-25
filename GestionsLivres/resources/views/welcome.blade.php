<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Livre</title>

    <link rel="stylesheet" href="{{ asset('assets/bootstrap.min.css') }}">
    <meta name="theme-color" content="#712cf9">
    <!-- style css -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body style="overflow: scroll;">
<header>
   <nav class="navbar navbar-expand-md navbar-dark bg-dark mb-4">
        <div class="container d-flex justify-content-between">
            <div class="navbar-brand">
                CRUD Project

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div>
                <a href="{{ route('livres.index') }}" class="btn text-white active me-2">Acceuil</a>
                <a class="btn btn-primary active" href="{{ route('livres.create') }}">Ajouter un livre</a>
            </div>
        </div>
    </nav>
</header>
    <main class="container-fluid px-5 mb-5">
        @yield('contenu')
    </main>
    <footer class="footer mt-5 py-3 bg-body-tertiary">
        <div class="container w-100">
            <div class="m-0 mx-auto">
                <div>
                    <span>UB0 <strong>1ère Note</strong></span>
                <span class="text-body-secondary">Laravel Projet | L4 2e module</span>
                </div>
            </div>
        </div>
</footer>
    <!-- Script Bootstrap -->
    <script src="{{ asset('assets/bootstrap.bundle.min.js') }}"></script>
    <!-- CDN SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>
