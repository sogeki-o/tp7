<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rechercher un article</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Rechercher un article par ID</h1>
        
        <form action="{{ route('articles.search') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="id" class="form-label">ID de l'article :</label>
                <input type="number" class="form-control @error('id') is-invalid @enderror" id="id" name="id" required>
                @error('id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary">Rechercher</button>
            <a href="{{ route('articles.index') }}" class="btn btn-secondary">Retour à la liste des articles</a>
        </form>
    </div>
</body>
</html>