@extends('layouts.app')
@section('content')
    <h1 style="text-align: center">register form</h1>
    <form action="{{route('register.handle')}}" method="POST">
        @csrf
        <div style="width: 300px; margin: auto; border:1px solid black; padding:20px; border-radius:10px">
        <div>
            <label for="name">Name</label><br>
            <input type="text" name="name" id="name" value="{{old('name')}}" required>
            @error('name')
                <div style="color:red">{{$message}}</div>
            @enderror
        </div>
        <div>
            <label for="email">E-mail</label><br>
            <input type="email" name="email" id="email" value="{{old('email')}}" required>
            @error('email')
                <div style="color:red">{{$message}}</div>
            @enderror
        </div>
        <div>
            <label>Password</label><br>
            <input type="password" name="password" required>
            @error('password') <div style="color:red">{{ $message }}</div> @enderror
        </div>
        <div>
            <label>Confirm password</label><br>
            <input type="password" name="password_confirmation" required>
       </div>
        <button type="submit">register</button>
        </div>
    </form>
@endsection