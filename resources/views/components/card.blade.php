@props(['title'])

<div {{ $attributes->merge(['class' => 'bg-white text-gray-800 p-4 rounded-lg shadow hover:shadow-lg transition']) }}>
    <h3 class="text-lg font-semibold mb-3">{{ $title }}</h3>
    <div class="text-sm text-gray-600">{{ $slot }}</div>
</div>
