<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #0f0f0f;
            color: #e5e5e5;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        h1 {
            margin-bottom: 30px;
            font-size: 2rem;
            color: #ffffff;
        }

        ul {
            list-style: none;
        }

        .log_out,
        .login {
            margin-top: 10px;
        }

        button,
        a {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #1c1c1c;
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            border: 1px solid #2e2e2e;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button {
            border: none;
        }

        button:hover,
        a:hover {
            background: #2a2a2a;
            transform: translateY(-2px);
        }

        i {
            font-size: 1rem;
            color: #9ca3af;
        }

        .links_name {
            font-size: 0.95rem;
        }
    </style>
</head>

<body>
    <h1>Hallo Admin</h1>

    @auth
    <ul>
        <li class="log_out">
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit">
                    <i class="fa-solid fa-arrow-left"></i>
                    <p class="links_name">Log out</p>
                </button>
            </form>
        </li>
    </ul>
    @else
    <ul>
        <li class="login">
            <a href="{{ route('login') }}">
                <i class="fa-solid fa-arrow-left"></i>
                <p class="links_name">Login</p>
            </a>
        </li>
    </ul>
    @endauth
</body>

</html>
