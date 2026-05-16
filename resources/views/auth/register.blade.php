<x-guest-layout>
    <div class="text-center mb-6">
        <h1 class="text-xl font-bold text-gray-800">Create an Account</h1>
        <p class="text-sm text-gray-500 mt-1">Register to start requesting documents.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div class="space-y-2">
            <x-input-label :value="__('I am registering as')" />
            <div class="grid grid-cols-2 gap-3" x-data="{ role: '{{ old('role', 'resident') }}' }">
                <label @click="role = 'resident'" :class="role === 'resident' ? 'border-primary-800 bg-primary-50 shadow-md shadow-primary-100' : 'border-gray-200 bg-white hover:border-gray-300 hover:bg-gray-50'" class="relative cursor-pointer p-3 border-2 rounded-xl text-center transition-all duration-150">
                    <input type="radio" name="role" value="resident" class="sr-only" :checked="role === 'resident'">
                    <svg :class="role === 'resident' ? 'text-primary-800' : 'text-gray-400'" class="w-6 h-6 mx-auto mb-1 transition-colors duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span :class="role === 'resident' ? 'text-primary-800' : 'text-gray-600'" class="text-sm font-medium transition-colors duration-150">Resident</span>
                </label>
                <label @click="role = 'admin'" :class="role === 'admin' ? 'border-primary-800 bg-primary-50 shadow-md shadow-primary-100' : 'border-gray-200 bg-white hover:border-gray-300 hover:bg-gray-50'" class="relative cursor-pointer p-3 border-2 rounded-xl text-center transition-all duration-150">
                    <input type="radio" name="role" value="admin" class="sr-only" :checked="role === 'admin'">
                    <svg :class="role === 'admin' ? 'text-primary-800' : 'text-gray-400'" class="w-6 h-6 mx-auto mb-1 transition-colors duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span :class="role === 'admin' ? 'text-primary-800' : 'text-gray-600'" class="text-sm font-medium transition-colors duration-150">Admin</span>
                </label>
            </div>
            <x-input-error :messages="$errors->get('role')" />
        </div>

        <div>
            <x-input-label for="name" :value="__('Full Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="e.g. Juan Dela Cruz" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="email@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="phone" :value="__('Phone Number')" />
            <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" placeholder="e.g. 09171234567" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="birthdate" :value="__('Birthdate')" />
            <x-text-input id="birthdate" class="block mt-1 w-full" type="date" name="birthdate" :value="old('birthdate')" />
            <x-input-error :messages="$errors->get('birthdate')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="purok" :value="__('Purok / Zone')" />
            <x-text-input id="purok" class="block mt-1 w-full" type="text" name="purok" :value="old('purok')" placeholder="e.g. Purok 1" />
            <x-input-error :messages="$errors->get('purok')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" placeholder="Min. 8 characters" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repeat your password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full py-2.5 px-4 bg-primary-800 text-white text-sm font-medium rounded-lg hover:bg-primary-900 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                {{ __('Create Account') }}
            </button>
        </div>

        <p class="text-center text-sm text-gray-600">
            {{ __('Already registered?') }}
            <a href="{{ route('login') }}" class="font-medium text-primary-800 hover:text-primary-700">Log in</a>
        </p>
    </form>
</x-guest-layout>
