<!DOCTYPE html>
<html>
<head>
    <title>Modifier - Mon-pp</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Modifier l'inscrit#{{$inscrit->id}}</h1>

        <form method="POST" action="/inscrits/{{ $inscrit->id }}">
            @csrf
            @method('PUT') <!-- Important : dit à Laravel que c'est un UPDATE -->
            
            <label>Nom</label>
            <input type="text" name="nom" value="{{ old('nom', $inscrit->nom) }}" required>
            @error('nom') <p class="error">{{ $message }}</p> @enderror

            <label>E-mail</label>
            <input type="email" name="email" value="{{ old('email', $inscrit->email) }}" required>
            @error('email') <p class="error">{{ $message }}</p> @enderror

            <label>Contact</label>
            <input type="text" name="contact" value="{{ old('contact', $inscrit->contact) }}" required>
            @error('contact') <p class="error">{{ $message }}</p> @enderror

            <label>password</label>
            <input type="password" name="password" value="{{ old('password', $inscrit->password) }}" required>
            @error('password') <p class="error">{{ $message }}</p> @enderror

            <button type="submit">Mettre à jour</button>
        </form>
        <a href="/inscrits">← Retour à la liste</a>
    </div>
</body>
</html>