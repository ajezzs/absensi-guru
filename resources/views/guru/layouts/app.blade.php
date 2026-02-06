<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Guru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="min-h-screen">

    <!-- HEADER -->
    <header class="bg-green-600 text-white p-4 flex justify-between items-center">
    <h1 class="text-xl font-bold">Sistem Absensi Guru</h1>

    <form method="POST" action="/logout">
        @csrf
        <button
            class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded text-sm font-semibold">
            Logout
        </button>
    </form>
</header>

    <!-- CONTENT -->
    <main class="p-6">
        @yield('content')
    </main>

</div>

</body>
</html>
