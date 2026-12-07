@extends('partials.layout')
@section('content')
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
        @foreach ($posts as $post)
            @include('partials.post-card')
        @endforeach
    </div>
    <div class="my-6">
        {{ $posts->links() }}
    </div>
@endsection
