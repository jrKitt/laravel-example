<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/sendData" method="post">
        @csrf
        <input type="text" name="name" id="" class="mt-2">
        <br>
        <input type="submit" value="ส่งไปหาโบ๊ท">
    </form>

    <br>

    <p>รายชื่อโบ๊ท</p>
    <ul>
        @foreach($boats as $boat)
        <li>{{ $boat->name }}</li>
        @endforeach
    </ul>

    @if(session('success'))
    <p>{{ session('success') }}</p>
    @endif
</body>
</html>
