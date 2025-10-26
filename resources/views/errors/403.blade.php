<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied</title>
    <style>
        :root {
            --primary: #2563eb;
            --bg: #f8fafc;
            --text: #1e293b;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: var(--bg);
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            margin: 0;
        }

        .card {
            text-align: center;
            background: white;
            padding: 2rem 2.5rem;
            border-radius: 1rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 90%;
            animation: fadeIn 0.4s ease-in;
        }

        .icon {
            font-size: 3.5rem;
            color: var(--primary);
        }

        h1 {
            font-size: 1.6rem;
            margin: 1rem 0 0.5rem;
        }

        p {
            font-size: 0.95rem;
            color: #475569;
            margin-bottom: 1.5rem;
        }

        a {
            display: inline-block;
            text-decoration: none;
            color: white;
            background: var(--primary);
            padding: 0.6rem 1.2rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: background 0.3s;
        }

        a:hover {
            background: #1e40af;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(10px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>
    <div class="card">
        <div class="icon"><i class="fas fa-lock"></i></div>
        <h1>Access Denied</h1>
        <p>You must be logged in to access this page. Please sign in to continue.</p>
        <a href="{{ route('login') }}">Go to Login</a>
    </div>
</body>
</html>
