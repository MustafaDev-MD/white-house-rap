@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand {{ $attributes }}>
        <x-slot name="logo" class="h-10 shrink-0">
            <x-site.crest alt="White House Rap" class="w-12" />
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand {{ $attributes }}>
        <x-slot name="logo" class="h-10 shrink-0">
            <x-site.crest alt="White House Rap" class="w-12" />
        </x-slot>
    </flux:brand>
@endif
