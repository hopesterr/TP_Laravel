<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $article->title }}</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 0 20px; }
        .tags span { background: #e74c3c; color: white; padding: 3px 8px; border-radius: 4px; font-size: 12px; margin-right: 5px; }
        .comment { border-left: 3px solid #e74c3c; padding: 10px; margin-bottom: 10px; background: #f9f9f9; }
        a { color: #e74c3c; text-decoration: none; }
    </style>
</head>
<body>
    <a href="/">← Retour aux articles</a>

    <h1>{{ $article->title }}</h1>
    <p>Par <b>{{ $article->user->name }}</b></p>

    <div class="tags">
        @foreach($article->tags as $tag)
            <span>{{ $tag->name }}</span>
        @endforeach
    </div>

    <p>{{ $article->body }}</p>

    <h3>Commentaires ({{ $article->comments->count() }})</h3>

    @forelse($article->comments as $comment)
        <div class="comment">
            <b>{{ $comment->user->name }}</b>
            <p>{{ $comment->body }}</p>
        </div>
    @empty
        <p>Aucun commentaire.</p>
    @endforelse
</body>
</html>