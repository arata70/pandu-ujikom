</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Livewire</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<style>
    .nav {
        background: #eceaea;
        min-height: 100vh;
    }

    #jdl {
        color: white;
        font-weight: bold;
    }
</style>

<body class="nav">
    <div class="navbar bg-sky-600">
        <button class="btn btn-ghost text-xl" id="jdl">ShikaRental</button>
    </div>
    {{-- Content --}}
    <main class="container mx-auto mt-6">
        {{ $slot }}
    </main>

    @livewireScripts
</body>

</html>