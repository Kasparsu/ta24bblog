<div class="card bg-base-300 shadow-sm">
    <div class="card-body">
        <h2 class="card-title">{{ $post->title }}</h2>
        @isset($posts)
            <p>{{ Str::limit($post->body, 150) }}</p>
        @else
            <p>{!! nl2br(htmlspecialchars($post->body)) !!}</p>
        @endisset
        <div class="card-actions justify-end">
            @isset($posts)
                <a href="{{ route('post', $post) }}" class="btn btn-primary">Read More</a>
            @endisset
        </div>
    </div>
</div>
