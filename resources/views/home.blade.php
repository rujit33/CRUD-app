<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My App</title>
</head>
<body>

    @auth
    <p>congratulations! You are logged in as {{auth()->user()->name}}</p>
    <form action="/logout" method="POST">
        @csrf
        <button type="submit">Logout</button>
    @else
     <div style="border: 1px solid black; padding: 10px;">
        <h1>Register</h1>
        <form action="/register" method="POST">
            @csrf
            <label for="name">Name:</label>
            <input type="text" id="name" name="name"><br><br>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email"><br><br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password"><br><br>
            <button type="submit">Register</button>
        </form>
    </div>
     <div style="border: 1px solid black; padding: 10px;">
        <h1>Login</h1>
        <form action="/login" method="POST">
            @csrf
            <label for="email">Email:</label>
            <input type="email" id="email" name="lemail"><br><br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="lpassword"><br><br>
            <button type="submit">Login</button>
        </form>
    </div>
    @endauth



   
</body>
</html>