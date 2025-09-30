<!DOCTYPE html>
<head>

</head>
<body>
    <a href="/"><p>Terug</p></a>
     <p> Nieuw project toevoegen : </p>
     <form action="{{ route('projects.store') }}" method="POST">
        @csrf

        <label>Project Code:</label><br>
        <input type="text" name="project_code" value="{{ old('project_code') }}"><br><br>

        <label>Naam:</label><br>
        <input type="text" name="name" value="{{ old('name') }}"><br><br>

        <label>Status:</label><br>
        <select name="status">
            <option value="planned">Planned</option>
            <option value="active">Active</option>
            <option value="on_hold">On Hold</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
        </select><br><br>

        <label>Startdatum:</label><br>
        <input type="date" name="start_date" value="{{ old('start_date') }}"><br><br>

        <button type="submit">Toevoegen</button>
    </form>
</body>
</html>