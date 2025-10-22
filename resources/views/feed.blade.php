@extends('layouts.app')

@section('header')
@include('layouts.components.nav')
@endsection

@section('main')
<main class="container my-4">
    @include('post.create')
    @foreach($posts as $post)
    <p class="text-light">{{ $post->content }}</p>
    <p class="text-light">{{ $post->created_at }}</p>
    @endforeach
    {{ $posts->links() }}
</main>

<script src="https://js.pusher.com/7.0/pusher.min.js"></script>
<script>
    // Enable pusher logging - don't include this in production
    Pusher.logToConsole = true;

    var pusher = new Pusher('5f08d2372a6b230c9a8b', {
        cluster: 'eu'
    });

    var channel = pusher.subscribe('posts');
    channel.bind('App\\Events\\PostCreated', function(data) {
        alert('New post created: ' + data.post.title);
        // You can also update the UI to show the new post
    });
</script>

@endsection
