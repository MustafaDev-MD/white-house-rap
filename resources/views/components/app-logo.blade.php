@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand name="White House Rap" {{ $attributes }}>
        <x-slot name="logo" class="grid size-8 place-items-center rounded-lg bg-cobalt text-white">
            <flux:icon.building-library class="size-4" aria-hidden="true" />
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="White House Rap" {{ $attributes }}>
        <x-slot name="logo" class="grid size-8 place-items-center rounded-lg bg-cobalt text-white">
            <flux:icon.building-library class="size-4" aria-hidden="true" />
        </x-slot>
    </flux:brand>
@endif
