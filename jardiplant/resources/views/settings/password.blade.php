<x-layout>
    <x-slot:title>Mot de passe</x-slot>

    <section class="mx-auto max-w-xl rounded-lg bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-green-900">Changer mon mot de passe</h1>

        <form method="POST" action="/settings/password" class="mt-6 grid gap-4">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password">Mot de passe actuel</label>
                <input type="password" name="current_password" id="current_password" class="field" required autocomplete="current-password">
                @error('current_password')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password">Nouveau mot de passe (8 caractères minimum)</label>
                <input type="password" name="password" id="password" class="field" required autocomplete="new-password">
                @error('password')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="field" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn">Enregistrer</button>
        </form>

        <p class="mt-4 text-sm">
            <a href="/settings/profile" class="text-green-800 underline">Retour à mon profil</a>
        </p>
    </section>
</x-layout>
