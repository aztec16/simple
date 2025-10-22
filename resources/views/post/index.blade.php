@foreach($posts as $post)
<p class="text-light">{{ $post->content }}</p>
<p class="text-light">{{ $post->created_at }}</p>
@endforeach