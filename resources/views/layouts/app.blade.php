<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div style="align-items: center; border:1px solid black; padding:10px; margin-bottom:10px; background:#eee  ">
        <nav>
            <button><a href="/">home page</a></button>
            
            @if (session() -> has('user_id'))
            <a href="{{route ('dashboard')}}">dashboard</a>
            <a href="{{route('posts.index')}}">my posts</a>
            <form action="{{route('logout')}}" method="POST" style="display: inline">@csrf<button type="submit">exit</button></form>
            @else
            <button>  <a href="{{route('login.form')}}">login</a>  </button>
            <button><a href="{{route('register.form')}}">register</a> </button>
            
            @endif
        </nav>
    </div>

    @if(session('success'))
        <div style="background:#0a04;color:#040;padding:8px;border:1px solid #0a08;margin:10px 0">{{session('success') }}</div>
    @endif
    @if(session('error'))
        <div style="background:#a004;color:#400;padding:8px;border:1px solid #a008;margin:10px 0">{{session('error') }}</div>
    @endif    

    @yield('content')
</body>
</html>