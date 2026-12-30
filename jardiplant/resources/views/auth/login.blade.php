<x-layout>
    <x-slot:title>Connexion</x-slot>

    <section class="mx-auto max-w-md rounded-lg bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-green-900">Connexion</h1>

        <form method="POST" action="/login" class="mt-6 grid gap-4">
            @csrf

            <div>
                <label for="email">Adresse e-mail</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" class="field" required autofocus autocomplete="email">
                @error('email')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" class="field" required autocomplete="current-password">
                @error('password')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2">
                <input type="checkbox" name="remember" value="1">
                Se souvenir de moi
            </label>

            <button type="submit" class="btn">Se connecter</button>
        </form>

        <p class="mt-4 text-sm">
            Pas encore de compte ? <a href="/register" class="text-green-800 underline">Inscrivez-vous</a>
        </p>
    </section>
</x-layout>
