<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — SimSun Futronics Inc.</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#060E1A] min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md px-8 py-10 bg-[#0D1F3C] border border-[#1A6CC4]/30 rounded-2xl shadow-2xl">

        <div class="text-center mb-10">
            <h1 class="text-2xl font-extrabold text-white">SimSun Futronics</h1>
            <p class="text-[#B8C8DC] text-sm mt-2">Admin Panel Login</p>
        </div>

        @if(session('error'))
            <div class="bg-red-500/20 text-red-400 px-4 py-3 rounded mb-6 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-500/20 text-red-400 px-4 py-3 rounded mb-6 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

       <form method="POST" action="{{ route('login.submit') }}">

    @csrf

    <div>
        <label>Email</label>
        <input type="email" name="email" required>
    </div>

    <div>
        <label>Password</label>
        <input type="password" name="password" required>
    </div>

    <button type="submit">Login</button>

</form>

    </div>

</body>
</html>