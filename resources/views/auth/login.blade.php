@extends('layouts.app')
@section('content')
<h1 style="text-align: center">log in</h1>
<form action="{{route ('login.handle')}}" method="POST" style="align-content: center">
    @csrf
    <div style="width: 300px; margin: auto; border:1px solid black; padding:20px; border-radius:10px">
    <div>
        <label>E-mail</label><br>
        <input type="email" name="email" value="{{old('email')}}" required>
        @error('email') <div style="color:red">{{$message}}</div> @enderror
    </div>
    <div>
        <label>Password</label><br>
        <input type="password" name="password" required>
        @error('password') <div style="color:red">{{$message}}</div> @enderror
    </div>
    <button type="submit">log in</button>
    <p>
        if you don't have an account <button><a href="{{route('register.form')}}">register</a> </button>
    </p>
    </div>
</form>
@endsection