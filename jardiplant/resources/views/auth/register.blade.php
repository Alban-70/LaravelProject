<x-layout>
    <x-slot:title>Inscription</x-slot>

    <section class="mx-auto max-w-md rounded-lg bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-green-900">Inscription</h1>

        <form method="POST" action="/register" class="mt-6 grid gap-4">
            @csrf

            <div>
                <label for="name">Nom</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" class="field" required autofocus autocomplete="name">
                @error('name')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email">Adresse e-mail</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" class="field" required autocomplete="email">
                @error('email')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password">Mot de passe (8 caractères minimum)</label>
                <input type="password" name="password" id="password" class="field" required autocomplete="new-password">
                @error('password')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="field" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn">Créer mon compte</button>
        </form>

        <p class="mt-4 text-sm">
            Déjà inscrit ? <a href="/login" class="text-green-800 underline">Connectez-vous</a>
        </p>
    </section>
</x-layout>
