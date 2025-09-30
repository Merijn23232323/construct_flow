<!DOCTYPE html>
<head>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="/"><p>Terug</p></a>
    <div class="flex mt-4 justify-center text-3xl">
        Alle projecten:
    </div>

    <div class="mt-8 justify-items-center">
        <ul>
            @foreach($projects as $p)
                <li>
                    {{ $p->name }} 
                    <a href="{{ route('projects.edit', $p->id) }}">Bewerken</a>
                    {{-- Delete form --}}
        <form action="{{ route('projects.destroy', $p->id) }}" method="POST" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Weet je zeker dat je dit site wilt verwijderen?')">🗑️</button>
        </form>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="flex justify-center mt-10">
        <a href="{{ route('projects.create') }}">
            <button class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                Create new
            </button>
        </a>
    </div>
</body>
</html>
