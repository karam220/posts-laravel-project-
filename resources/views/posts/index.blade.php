@extends('layouts.app')
@section('content')
    <h1>all posts</h1>
    <p><a href="{{route('posts.create')}}">Add new post</a></p>

    @if ($posts->isEmpty())
        <p>No posts available.</p>
    @else    
        @foreach ($posts as $post)
            <div style="border:1px solid black; padding:10px; margin-bottom:10px;">
                <h2>{{ $post->title }}</h2>
                <p>{{ $post->body }}</p>
                <p>by: {{ $post->user->name }}</p>
            </div>
            <div>
                <a href="{{ route('posts.show',$post) }}">show</a>
                <a href="{{route ('posts.edit',$post)}}">edit</a>
                <form action="{{route('posts.destroy',$post)}} " method="POST" style="display: inline" onsubmit="return confirm('delete?');">
                @csrf
                @method('DELETE')
                <button type="submit">delete</button>
                </form>
            </div>
        @endforeach
    @endif
@endsection                    