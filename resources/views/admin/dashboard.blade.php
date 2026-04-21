<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">Administration</span>
            <div class="ms-auto d-flex align-items-center gap-3">
                <span class="text-white">Bonjour, {{ Auth::guard('admin')->user()->nom }}</span>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Déconnexion</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="alert alert-warning">
            Vous êtes connecté en tant qu'administrateur.
        </div>
        <h2>Tableau de bord Admin</h2>
        <p>Bienvenue <strong>{{ Auth::guard('admin')->user()->nom }}</strong> !</p>
    </div>
</body>
</html>
