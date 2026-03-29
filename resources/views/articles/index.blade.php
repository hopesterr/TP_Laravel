<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Articles</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 0 20px; }
        .article { border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 8px; }
        .tags span { background: #e74c3c; color: white; padding: 3px 8px; border-radius: 4px; font-size: 12px; margin-right: 5px; }
        a { color: #e74c3c; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Liste des articles</h1>

    @forelse($articles as $article)
        <div class="article">
            <h2><a href="{{ route('articles.show', $article->id) }}">{{ $article->title }}</a></h2>
            <p>Par <b>{{ $article->user->name }}</b> — {{ $article->comments->count() }} commentaire(s)</p>
            <div class="tags">
                @foreach($article->tags as $tag)
                    <span>{{ $tag->name }}</span>
                @endforeach
            </div>
        </div>
    @empty
        <p>Aucun article.</p>
    @endforelse
</body>
</html>