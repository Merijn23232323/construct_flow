<!DOCTYPE html>
<head></head>
<body>
       <a href="/"><p>Terug</p></a>
    <p>Website editen :</p>

    <form action="{{ route('sites.update', $site->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Site Code:</label><br>
        <input type="text" name="site_code" 
               value="{{ old('site_code', $site->site_code) }}"><br><br>

        <label>Naam:</label><br>
        <input type="text" name="name" 
               value="{{ old('name', $site->name) }}"><br><br>

        <label>Stad:</label><br>
        <input type="text" name="city" 
               value="{{ old('city', $site->city) }}"><br><br>

        <label>Land (ISO 2 letters):</label><br>
        <input type="text" name="country" maxlength="2" 
               value="{{ old('country', $site->country) }}"><br><br>

        <button type="submit">Opslaan</button>
        <a href="{{ route('sites.index') }}">Annuleren</a>
    </form>
</body>
</html>
