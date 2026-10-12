<div>
    <x-input-label for="name" :value="__('Client name')" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                  :value="old('name', $client->name ?? '')" required />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="contact_email" :value="__('Contact email')" />
    <x-text-input id="contact_email" name="contact_email" type="email" class="mt-1 block w-full"
                  :value="old('contact_email', $client->contact_email ?? '')" required />
    <x-input-error :messages="$errors->get('contact_email')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="phone" :value="__('Phone')" />
    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full"
                  :value="old('phone', $client->phone ?? '')" />
    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="industry" :value="__('Industry')" />
    <x-text-input id="industry" name="industry" type="text" class="mt-1 block w-full"
                  :value="old('industry', $client->industry ?? '')" />
    <x-input-error :messages="$errors->get('industry')" class="mt-2" />
</div>