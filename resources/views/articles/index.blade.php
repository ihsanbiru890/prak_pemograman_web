@extends('layouts.app')
@section('title', 'Articles')
@section('content')
<section class="card">
    <h2>Daftar Artikel</h2>
    <p><a href="{{ route('articles.create') }}">+ Artikel Baru</a></p>

    @if ($articles->isNotEmpty())
        <ul>
            @foreach ($articles as $article)
                <li style="margin-bottom: .75rem;">
                    <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
                    <small class="muted">oleh {{ $article->user->name }}</small>
                    @if ($article->user_id === auth()->id())
                        <span class="muted">|</span>
                        <a href="{{ route('articles.edit', $article) }}">Edit</a>
                        <form action="{{ route('articles.destroy', $article) }}" method="POST" class="inline" onsubmit="return confirm('Hapus artikel ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    @endif
                </li>
            @endforeach
        </ul>
        {{ $articles->links('pagination::default') }}
    @else
        <p class="muted">Belum ada artikel.</p>
    @endif
</section>
@endsection
