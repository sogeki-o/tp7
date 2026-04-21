<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'article</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    {{-- Barre de navigation --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
        <a class="navbar-brand" href="{{ route('articles.index') }}">Gestion Articles</a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-white">{{ Auth::user()->name }}</span>
            <span class="badge {{ Auth::user()->role === 'admin' ? 'bg-danger' : 'bg-secondary' }}">
                {{ ucfirst(Auth::user()->role) }}
            </span>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light">Déconnexion</button>
            </form>
        </div>
    </nav>

    <div class="container mt-5">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <h1 class="mb-4">Détails</h1>

        <div class="card">
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>Id</th>
                        <td>{{ $article->id }}</td>
                    </tr>
                    <tr>
                        <th>Désignation</th>
                        <td>{{ $article->designation }}</td>
                    </tr>
                    <tr>
                        <th>Prix</th>
                        <td>{{ number_format($article->prix, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Quantité</th>
                        <td>{{ $article->quantite }}</td>
                    </tr>
                </table>

                <a href="{{ route('articles.index') }}" class="btn btn-secondary">Retour à la liste</a>
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-warning">Modifier</a>
                    <form action="{{ route('articles.destroy', $article->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Supprimer cet article ?')">Supprimer</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</body>
</html>