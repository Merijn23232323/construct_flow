<!DOCTYPE html>
<head>

</head>
<body>
    <a href="/"><p>Terug</p></a>
   <p> Nieuwe website toevoegen : </p>
    <form action="{{ route('sites.store') }}" method="POST">
        @csrf

        <label>Site Code:</label><br>
        <input type="text" name="site_code" value="{{ old('site_code') }}"><br><br>

        <label>Naam:</label><br>
        <input type="text" name="name" value="{{ old('name') }}"><br><br>

        <label>Stad:</label><br>
        <input type="text" name="city" value="{{ old('city') }}"><br><br>

        <label>Land (ISO 2 letters):</label><br>
        <input type="text" name="country" maxlength="2" value="{{ old('country') }}"><br><br>

        <button type="submit">Toevoegen</button>
    </form>
</body>
</html>