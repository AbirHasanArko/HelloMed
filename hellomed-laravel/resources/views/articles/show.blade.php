@extends('layouts.app')

<style>
    .article-body {
        font-size: 15px;
        line-height: 1.9;
        color: var(--text);
    }
    .article-body h1,
    .article-body h2,
    .article-body h3,
    .article-body h4,
    .article-body h5,
    .article-body h6 {
        margin-top: 1.6em;
        margin-bottom: 0.5em;
        font-weight: 700;
        line-height: 1.35;
        color: var(--text);
    }
    .article-body h2 { font-size: 1.45rem; }
    .article-body h3 { font-size: 1.2rem; }
    .article-body h4 { font-size: 1rem; }
    .article-body p { margin-bottom: 0.9em; }
    .article-body ul,
    .article-body ol {
        margin: 0.5em 0 1em 0;
        padding-left: 1.8em;
    }
    .article-body ul { list-style-type: disc; }
    .article-body ol { list-style-type: decimal; }
    .article-body li { margin-bottom: 0.3em; }
    .article-body blockquote {
        border-left: 4px solid var(--primary);
        padding: 12px 18px;
        margin: 1.2em 0;
        background: var(--surface-hover);
        border-radius: 0 8px 8px 0;
        font-style: italic;
        color: var(--text-secondary);
    }
    .article-body pre,
    .article-body .ql-syntax {
        background: #1e1e2e;
        color: #cdd6f4;
        border-radius: 8px;
        padding: 16px 20px;
        overflow-x: auto;
        font-family: 'Fira Code', 'Courier New', monospace;
        font-size: 13.5px;
        line-height: 1.7;
        margin: 1em 0;
        white-space: pre-wrap;
    }
    .article-body code {
        background: var(--surface-hover);
        padding: 2px 6px;
        border-radius: 4px;
        font-family: 'Fira Code', 'Courier New', monospace;
        font-size: 0.88em;
        color: var(--primary);
    }
    .article-body a {
        color: var(--primary);
        text-decoration: underline;
        text-underline-offset: 3px;
    }
    .article-body a:hover { opacity: 0.8; }
    .article-body img {
        max-width: 100%;
        border-radius: 10px;
        margin: 0.8em 0;
    }
    .article-body strong { font-weight: 700; }
    .article-body em { font-style: italic; }
    .article-body u { text-decoration: underline; }
    .article-body s { text-decoration: line-through; }
    .article-body sub { vertical-align: sub; font-size: 0.8em; }
    .article-body sup { vertical-align: super; font-size: 0.8em; }
    .article-body .ql-align-center { text-align: center; }
    .article-body .ql-align-right  { text-align: right; }
    .article-body .ql-align-justify { text-align: justify; }
    .article-body iframe {
        max-width: 100%;
        border-radius: 8px;
        margin: 0.8em 0;
    }
    .article-body hr {
        border: none;
        border-top: 1px solid var(--border);
        margin: 1.5em 0;
    }
</style>

@section('content')
    <section class="section fade-in">
        <div class="card" style="padding:0;overflow:hidden;">
            @if ($article->cover_image_path)
                <div style="position:relative;width:100%;height:300px;overflow:hidden;">
                    <img src="{{ Storage::url($article->cover_image_path) }}" alt="{{ $article->title }}" style="width:100%;height:100%;object-fit:cover;">
                    <div style="position:absolute;inset:0;background:var(--overlay-gradient);"></div>
                    <div style="position:absolute;bottom:24px;left:28px;right:28px;">
                        <span class="tag" style="background:rgba(255,255,255,0.2);color:white;">{{ $article->category?->name }}</span>
                        <h1 style="color:white;-webkit-text-fill-color:white;background:none;margin-bottom:8px;">{{ $article->title }}</h1>
                        <div style="color:rgba(255,255,255,0.8);font-size:13px;">
                            {{ $article->published_at?->format('M d, Y') }} ·
                            Writer doctor: {{ $article->author?->doctorProfile?->name ?? $article->author?->name ?? 'HelloMed Team' }}
                        </div>
                    </div>
                </div>
            @else
                <div style="padding:28px;">
                    <div class="tag">{{ $article->category?->name }}</div>
                    <h1>{{ $article->title }}</h1>
                    <div class="muted" style="font-size:13px;">
                        {{ $article->published_at?->format('M d, Y') }} ·
                        Writer doctor: {{ $article->author?->doctorProfile?->name ?? $article->author?->name ?? 'HelloMed Team' }}
                    </div>
                </div>
            @endif
            <div style="padding:28px;">
                <p style="font-size:1.05rem;line-height:1.8;color:var(--text-secondary);">{{ $article->excerpt }}</p>
                <p><strong>Average reader rating:</strong> {{ $averageRating > 0 ? $averageRating.'/5' : 'No ratings yet' }}</p>
            </div>
        </div>
    </section>

    <section class="section fade-in">
        <div class="card">
            <div class="article-body">
                {!! $article->body !!}
            </div>
        </div>
    </section>

    <section class="section fade-in">
        <div class="card">
            <h3>Reader comments</h3>
            @auth
                @if (auth()->user()->role === 'patient')
                    <form method="POST" action="{{ route('articles.comments.store', $article) }}" style="margin-bottom: 20px; padding: 20px; background: var(--surface-hover); border-radius: 14px;">
                        @csrf
                        <label>
                            Rating (optional)
                            <select name="rating">
                                <option value="">No rating</option>
                                @foreach ([5,4,3,2,1] as $score)
                                    <option value="{{ $score }}">{{ $score }} / 5</option>
                                @endforeach
                            </select>
                        </label>
                        <label>
                            Comment
                            <textarea name="comment" required></textarea>
                        </label>
                        <button class="button" type="submit">Post comment</button>
                    </form>
                @endif
            @endauth

            <div class="list">
                @forelse ($article->comments as $comment)
                    <div class="list-item" style="display:flex;gap:14px;align-items:flex-start;">
                        <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg, var(--gradient-start), var(--gradient-end));display:grid;place-items:center;flex-shrink:0;color:white;font-weight:700;font-size:13px;">
                            {{ strtoupper(substr($comment->user?->name ?? '?', 0, 1)) }}
                        </div>
                        <div>
                            <strong>{{ $comment->user?->name }}{{ $comment->rating ? ' · '.$comment->rating.'/5' : '' }}</strong>
                            <p style="margin-bottom:0;">{{ $comment->comment }}</p>
                        </div>
                    </div>
                @empty
                    <div class="list-item muted">No comments yet.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
