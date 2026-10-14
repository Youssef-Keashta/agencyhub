<div>
    <x-input-label for="client_id" :value="__('Client')" />
    <select id="client_id" name="client_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
        <option value="">— Select a client —</option>
        @foreach ($clients as $client)
            <option value="{{ $client->id }}" @selected(old('client_id', $campaign->client_id ?? null) == $client->id)>
                {{ $client->name }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('client_id')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="name" :value="__('Campaign name')" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                  :value="old('name', $campaign->name ?? '')" required />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="channel" :value="__('Channel')" />
    <select id="channel" name="channel" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
        <option value="">— Select a channel —</option>
        @foreach (\App\Enums\CampaignChannel::cases() as $channel)
            <option value="{{ $channel->value }}" @selected(old('channel', $campaign->channel?->value ?? '') === $channel->value)>
                {{ $channel->label() }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('channel')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="budget" :value="__('Budget')" />
    <x-text-input id="budget" name="budget" type="number" step="0.01" min="0" class="mt-1 block w-full"
                  :value="old('budget', $campaign->budget ?? '')" required />
    <x-input-error :messages="$errors->get('budget')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="start_date" :value="__('Start date')" />
    <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full"
                  :value="old('start_date', isset($campaign) && $campaign->start_date ? $campaign->start_date->format('Y-m-d') : '')" required />
    <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="end_date" :value="__('End date')" />
    <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full"
                  :value="old('end_date', isset($campaign) && $campaign->end_date ? $campaign->end_date->format('Y-m-d') : '')" required />
    <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="status" :value="__('Status')" />
    <select id="status" name="status" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
        @foreach (\App\Enums\CampaignStatus::cases() as $status)
            <option value="{{ $status->value }}" @selected(old('status', $campaign->status?->value ?? 'draft') === $status->value)>
                {{ $status->label() }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('status')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="notes" :value="__('Notes')" />
    <textarea id="notes" name="notes" rows="4" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('notes', $campaign->notes ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
</div>