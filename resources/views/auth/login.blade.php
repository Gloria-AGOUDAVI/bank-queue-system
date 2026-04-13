<x-guest-layout>

    <div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">

        <div class="bg-white shadow-2xl rounded-2xl p-10 max-w-md w-full">

            <!-- Logo -->
            <div class="text-center mb-6">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="mx-auto h-16 w-16 mb-4">
                <h1 class="text-3xl font-bold text-blue-900">
                    Bank Queue System
                </h1>
                <p class="text-gray-500 text-sm">
                    Connexion à votre espace admin
                </p>
            </div>

            <!-- Erreurs -->
            @if ($errors->any())
                <div class="mb-4 text-red-500 text-sm text-center">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" required
                        class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-yellow-400 focus:outline-none">
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700">Mot de passe</label>
                    <input type="password" name="password" required
                        class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-yellow-400 focus:outline-none">
                </div>

                <!-- Bouton -->
                <button type="submit"
                    class="w-full bg-blue-800 text-white py-2 rounded-lg hover:bg-blue-900 transition duration-300 font-semibold">
                    Se connecter
                </button>
            </form>

            <!-- Lien inscription -->
            @if (Route::has('register'))
                <p class="mt-4 text-center text-gray-600 text-sm">
                    Pas de compte ?
                    <a href="{{ route('register') }}" class="text-yellow-500 font-medium hover:underline">
                        S'inscrire
                    </a>
                </p>
            @endif

        </div>

    </div>

</x-guest-layout>