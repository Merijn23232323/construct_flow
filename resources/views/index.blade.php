<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Construct flow</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col items-center justify-center gap-6 bg-gray-100">

    <div class="border-4 border-black flex items-center justify-center w-64 h-32">
        <a href="/sites"><p class="text-lg font-bold">Sites bekijken</p></a>
    </div>

    <div class="border-4 border-black flex items-center justify-center w-64 h-32">
        <a href="/projects"><p class="text-lg font-bold">Projecten bekijken</p></a>
    </div>

</body>
</html>
