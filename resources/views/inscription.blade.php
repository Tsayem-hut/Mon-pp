<!DOCTYPE html>
<html>
<head>
    <title>Inscription - Mon-pp</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Créer un compte</h1>

        @if(session('error'))
            <p class="error text-center">{{ session('error') }}</p>
        @endif

        <form method="POST" action="/inscription">
            @csrf
            
            <label>Nom</label>
            <input type="text" name="nom" value="{{ old('nom') }}" required>
            @error('nom') <p class="error">{{ $message }}</p> @enderror

            <label>E-mail</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email') <p class="error">{{ $message }}</p> @enderror

            <label>Contact</label>
            <input type="text" name="contact" value="{{ old('contact') }}" required>
            @error('contact') <p class="error">{{ $message }}</p> @enderror

            <label>Mot de passe</label>
            <input type="password" name="password" required>
            @error('password') <p class="error">{{ $message }}</p> @enderror

            <button type="submit">S'inscrire</button>
        </form>
        <a href="/">← Retour à l'accueil</a>
    </div>
</body>
</html>


