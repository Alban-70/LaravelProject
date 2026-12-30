<x-layout>
    <x-slot:title>Mon profil</x-slot>

    <div class="mx-auto grid max-w-xl gap-6">
        <section class="rounded-lg bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-bold text-green-900">Mon profil</h1>

            <form method="POST" action="/settings/profile" class="mt-6 grid gap-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="name">Nom</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="field" required autocomplete="name">
                    @error('name')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email">Adresse e-mail</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="field" required autocomplete="email">
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn">Enregistrer</button>
            </form>

            <p class="mt-4 text-sm">
                <a href="/settings/password" class="text-green-800 underline">Changer mon mot de passe</a>
            </p>
        </section>

        <section class="rounded-lg bg-white p-6 shadow-sm">
            <h2 class="text-xl font-semibold text-red-700">Supprimer mon compte</h2>
            <p class="mt-2">Vos plantes et vos conseils seront aussi supprimés. Cette action est définitive.</p>

            <form method="POST" action="/settings/profile" class="mt-4 grid gap-4" onsubmit="return confirm('Voulez-vous vraiment supprimer votre compte ?')">
                @csrf
                @method('DELETE')

                <div>
                    <label for="password">Mot de passe</label>
                    <input type="password" name="password" id="password" class="field" required autocomplete="current-password">
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-danger">Supprimer mon compte</button>
            </form>
        </section>
    </div>
</x-layout>
