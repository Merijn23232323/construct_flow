<!DOCTYPE html>
<head></head>
<body>
    <a href="/"><p>Terug</p></a>
    <p>Project bewerken:</p>

    <form action="{{ route('projects.update', $project->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Project Code:</label><br>
        <input type="text" name="project_code" 
               value="{{ old('project_code', $project->project_code) }}"><br><br>

        <label>Naam:</label><br>
        <input type="text" name="name" 
               value="{{ old('name', $project->name) }}"><br><br>

        <label>Status:</label><br>
        <select name="status">
            @php
                $statuses = ['planned', 'active', 'on_hold', 'completed', 'cancelled'];
            @endphp
            @foreach($statuses as $status)
                <option value="{{ $status }}" {{ old('status', $project->status) == $status ? 'selected' : '' }}>
                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                </option>
            @endforeach
        </select><br><br>

        <label>Startdatum:</label><br>
        <input type="date" name="start_date" 
               value="{{ old('start_date', $project->start_date) }}"><br><br>

        <button type="submit">Opslaan</button>
        <a href="{{ route('projects.index') }}">Annuleren</a>
    </form>
</body>
</html>
>
</html>
