<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Articles</title>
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
        <h1 class="text-center mb-4">Liste des Articles</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-3">
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('articles.create') }}" class="btn btn-primary">Créer un article</a>
            @endif
            <a href="{{ route('articles.search.form') }}" class="btn btn-info">Rechercher Article</a>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Désignation</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($articles as $article)
                <tr>
                    <td>{{ $article->id }}</td>
                    <td>{{ $article->designation }}</td>
                    <td>{{ number_format($article->prix, 2) }} DH</td>
                    <td>{{ $article->quantite }}</td>
                    <td>
                        <a href="{{ route('articles.show', $article->id) }}" class="btn btn-sm btn-info">Afficher</a>
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                            <form action="{{ route('articles.destroy', $article->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">Supprimer</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>