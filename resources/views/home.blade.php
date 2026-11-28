<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    @auth
    <p>Congrats</p>
    <form action="/logout" method="POST">
        @csrf

        <button> Log Out </button>
    </form>
    @else
    <h1>Welcome to the Home Page</h1>
    <div style="border: 1px solid black; padding: 20px; margin: 20px;">
        <h2>Register</h2>
        <form action="/register" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Name">
            <input type="text" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Password">
            <button>Register</button>
        </form>
    </div>
    <div style="border: 1px solid black; padding: 20px; margin: 20px;">
        <h2>Login </h2>
        <form action="/login" method="POST">
            @csrf
            <input type="text" name="loginname" placeholder="Name">
            <input type="password" name="loginpassword" placeholder="Password">
            <button>Log In</button>
        </form>
    </div>
    @endauth
</body>
</html>