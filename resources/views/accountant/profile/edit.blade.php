<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Your Accountant Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('accountant.profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <!-- Phone Number -->
                        <div>
                            <x-input-label for="phone_number" :value="__('Phone Number')" />
                            <x-text-input id="phone_number" class="block mt-1 w-full" type="text" name="phone_number"
                                :value="old('phone_number', $profile->phone_number)" autofocus />
                            <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
                        </div>

                        <!-- Certification Number -->
                        <div class="mt-4">
                            <x-input-label for="certification_number" :value="__('Certification Number')" />
                            <x-text-input id="certification_number" class="block mt-1 w-full" type="text"
                                name="certification_number" :value="old('certification_number', $profile->certification_number)" />
                            <x-input-error :messages="$errors->get('certification_number')" class="mt-2" />
                        </div>

                        <!-- Years of Experience -->
                        <div class="mt-4">
                            <x-input-label for="years_of_experience" :value="__('Years of Experience')" />
                            <x-text-input id="years_of_experience" class="block mt-1 w-full" type="number"
                                name="years_of_experience" :value="old('years_of_experience', $profile->years_of_experience)" />
                            <x-input-error :messages="$errors->get('years_of_experience')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ml-4">
                                {{ __('Update Profile') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>