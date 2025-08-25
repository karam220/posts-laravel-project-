@extends('layouts.app')
@section('content')
<h1>edit post</h1>
<form action="{{route('posts.update',$post)}}" method="POST">
    @csrf
    @method('PUT')
    <div>
        <label>Title</label><br>
        <input type="text" name="title" value="{{old('title',$post->title)}}" required>
        @error('title') <div style="color: red">{{$message}}</div>@enderror
    </div>
    <div>
        <label>Body</label><br>
        <textarea name="body" rows="5">{{old('body',$post->body)}}</textarea>
        @error('body') <div style="color: red">{{$message}}</div>@enderror
    </div>
    <button type="submit">edit</button>        
</form>
@endsection