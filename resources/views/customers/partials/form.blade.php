@csrf

<div class="space-y-6">
    <div>
        <x-input-label for="first_name" :value="__('Name')" />
        <x-text-input
            id="first_name"
            name="first_name"
            type="text"
            class="mt-1 block w-full"
            :value="old('first_name', $customer->first_name ?? '')"
            required
        />
        <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="last_name" :value="__('Surname')" />
        <x-text-input
            id="last_name"
            name="last_name"
            type="text"
            class="mt-1 block w-full"
            :value="old('last_name', $customer->last_name ?? '')"
            required
        />
        <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="email" :value="__('Email')" />
        <x-text-input
            id="email"
            name="email"
            type="email"
            class="mt-1 block w-full"
            :value="old('email', $customer->email ?? '')"
            required
        />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="phone" :value="__('Telephone')" />
        <x-text-input
            id="phone"
            name="phone"
            type="text"
            class="mt-1 block w-full"
            :value="old('phone', $customer->phone ?? '')"
        />
        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
    </div>

</div>