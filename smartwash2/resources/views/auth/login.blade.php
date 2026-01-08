<!DOCTYPE html>
<html>
<head>
    <title>Login - Smart Wash</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<form method="POST" action="/login"
class="bg-white p-10 rounded-2xl w-96 shadow-lg">
@csrf

<h2 class="text-2xl font-bold mb-8 text-center">Login</h2>

<input
    type="email"
    name="email"
    placeholder="Email"
    class="w-full mb-4 p-4 border rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-400"
    required
>

<input
    type="password"
    name="password"
    placeholder="Password"
    class="w-full mb-6 p-4 border rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-400"
    required
>

<button
    type="submit"
    class="w-full bg-yellow-400 hover:bg-yellow-500 py-4 rounded-lg font-semibold text-lg">
    Login
</button>

</form>

</body>
</html>
