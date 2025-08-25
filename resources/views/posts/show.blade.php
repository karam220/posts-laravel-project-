@extends('layouts.app')
@section('content')
    <h1>{{$post->title}}</h1>
    <article>{{$post->body}}</article>
    <p><a href="{{route('posts.index')}}">back</a></p>