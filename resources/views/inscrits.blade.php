<!DOCTYPE html>
<html>
<head>
    <title>Liste des inscrits - Admin</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container" style="max-width: 900px;">
        <h1>Liste des inscrits - Admin</h1>

        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>E-mail</th>
                    <th>Contact</th>
                    <th>Date inscription</th>
                    <th>Actions</th> <!-- NOUVELLE COLONNE -->
                </tr>
            </thead>
            <tbody>
                @foreach($inscrits as $inscrit)
                <tr>
                    <td>{{ $inscrit->id }}</td>
                    <td>{{ $inscrit->nom }}</td>
                    <td>{{ $inscrit->email }}</td>
                    <td>{{ $inscrit->contact }}</td>
                    <td>{{ $inscrit->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <!-- Bouton Modifier -->
                        <a href="/inscrits/{{ $inscrit->id }}/edit" style="background: #ffc107; color: black; padding: 5px 10px; border-radius: 4px; text-decoration: none; margin-right: 5px;">Modifier</a>
                        
                        <!-- Bouton Supprimer -->
                        <form method="POST" action="/inscrits/{{ $inscrit->id }}" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Supprimer cet inscrit ?')" style="background: #dc3545; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer;">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <a href="/">← Retour accueil</a>
    </div>
</body>
</html>
