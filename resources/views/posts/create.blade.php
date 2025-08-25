@extends('layouts.app')
@section('content')
    <h1>create new post</h1>
    <form action="{{route('posts.store')}}" method="POST">
        @csrf
        <div>
            <label >Title</label>
            <input type="text" name="title" value="{{old('title')}}" required>
            @error('title') <div style="color:red">{{$message}}</div> @enderror
        </div>
        <div>
            <label >Body</label><br>
            <textarea name="body" rows="5">{{old('body')}}</textarea>
            @error('body') <div style="color:red">{{$message}}</div> @enderror
        </div>
        <button type="submit">create</button>
    </form>
@endsection