@extends('layouts.app')
@section('content')
<h1 style="text-align: center">Dashboard</h1>
<h2>Hello, {{$user?->name}}!</h2><br>
<h3>Watch your posts here:<br>
<p><a href="{{route('posts.index')}}">Go to posts</a></p>
</h3>
@endsection-