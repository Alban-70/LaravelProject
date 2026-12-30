<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} - Jardi Plant</title>
        @vite('resources/css/app.css')
    </head>
    <body class="min-h-screen bg-green-50 font-sans text-gray-800 antialiased">
        <header class="border-b border-green-100 bg-white">
            <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4 px-6 py-4">
                <a href="/" class="text-2xl font-bold text-green-800">Jardi Plant</a>

                <nav class="flex flex-wrap items-center gap-4 text-green-800">
                    <a href="/" class="hover:underline">Accueil</a>
                    <a href="/plantes" class="hover:underline">Catalogue</a>
                    @if (Auth::check())
                        <a href="/jardin" class="hover:underline">Mon jardin</a>
                        <a href="/settings/profile" class="hover:underline">{{ Auth::user()->name }}</a>
                        <form method="POST" action="/logout">
                            @csrf
                            <button type="submit" class="hover:underline">Déconnexion</button>
                        </form>
                    @else
                        <a href="/login" class="hover:underline">Connexion</a>
                        <a href="/register" class="hover:underline">Inscription</a>
                    @endif
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-5xl px-6 py-8">
            @if (session('status'))
                <p role="status" class="mb-6 rounded bg-green-100 px-4 py-3 text-green-900">{{ session('status') }}</p>
            @endif

            {{ $slot }}
        </main>
    </body>
</html>
