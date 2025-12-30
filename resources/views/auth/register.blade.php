<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <x-input-error :messages="$errors->all()" />


        <!-- Nom -->
        <div>
            <x-input-label for="nom" :value="__('الإسم')" />
            <x-text-input id="nom" class="block mt-1 w-full" type="text" name="nom" :value="old('nom')" required autofocus autocomplete="nom" />
            <x-input-error :messages="$errors->get('nom')" class="mt-2" />
        </div>

        <!-- Prénom -->
        <div>
            <x-input-label for="prenom" :value="__('اللقب')" />
            <x-text-input id="prenom" class="block mt-1 w-full" type="text" name="prenom" :value="old('prenom')" required autofocus autocomplete="prenom" />
            <x-input-error :messages="$errors->get('prenom')" class="mt-2" />
        </div>

        <!-- Matière -->
        <div class="mt-4">
            <x-input-label for="matiere_id" value="المادة" />

            <select
                id="matiere_id"
                name="matiere_id"
                class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700
                    dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500
                    focus:ring-indigo-500"
                required
            >
                <option value="">-- اختر المادة --</option>
                @foreach($matieres as $matiere)
                    <option value="{{ $matiere->id }}">
                        {{ $matiere->nom }}
                    </option>
                @endforeach
            </select>

            <x-input-error :messages="$errors->get('matiere_id')" class="mt-2" />
        </div>


        <!-- Matricule -->
        <div>
            <x-input-label for="matricule" :value="__('المعرف الوحيد')" />
            <x-text-input id="matricule" class="block mt-1 w-full" type="text" name="matricule" :value="old('matricule')" required autofocus autocomplete="matricule" />
            <x-input-error :messages="$errors->get('matricule')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('بريد الكتروني')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('كلمة العبور')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('تأكيد كلمة العبور')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('لديك حساب?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('دخول') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
