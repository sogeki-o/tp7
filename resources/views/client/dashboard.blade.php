<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord Client</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand">Espace Client</span>
            <div class="ms-auto d-flex align-items-center gap-3">
                <span class="text-white">Bonjour, {{ Auth::guard('client')->user()->name }}</span>
                <form action="{{ route('client.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Déconnexion</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="alert alert-success">
            Vous êtes connecté en tant que client.
        </div>
        <h2>Tableau de bord</h2>
        <table class="table table-bordered" style="max-width:500px">
            <tr><th>Nom</th><td>{{ Auth::guard('client')->user()->name }}</td></tr>
            <tr><th>Email</th><td>{{ Auth::guard('client')->user()->email }}</td></tr>
            <tr><th>Type</th><td>{{ ucfirst(Auth::guard('client')->user()->type) }}</td></tr>
            <tr><th>Compte actif</th><td>{{ Auth::guard('client')->user()->is_active ? 'Oui' : 'Non' }}</td></tr>
            <tr><th>Dernière connexion</th><td>{{ Auth::guard('client')->user()->last_login_at?->format('d/m/Y H:i') ?? '-' }}</td></tr>
        </table>
    </div>
</body>
</html>
