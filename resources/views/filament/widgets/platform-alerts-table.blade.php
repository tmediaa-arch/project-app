@php
    $alerts = $this->getAlerts();
@endphp

<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">هشدارهای پلتفرم</x-slot>
        <x-slot name="description">رویدادهایی که نیازمندِ اقدامِ اپراتور هستند</x-slot>

        @if ($alerts->isEmpty())
            <div class="text-sm text-gray-500 py-4 text-center">
                هیچ هشدارِ فعالی وجود ندارد — وضعیتِ پلتفرم سالم است.
            </div>
        @else
            <div class="divide-y divide-gray-100 dark:divide-white/10">
                @foreach ($alerts as $alert)
                    <a href="{{ $alert['url'] }}" class="flex items-start gap-3 py-3 hover:bg-gray-50 dark:hover:bg-white/5 px-2 -mx-2 rounded-lg transition">
                        <span @class([
                            'mt-1 inline-flex items-center justify-center w-6 h-6 rounded-full flex-shrink-0',
                            'bg-red-100 text-red-600 dark:bg-red-900/40 dark:text-red-400' => $alert['severity'] === 'danger',
                            'bg-amber-100 text-amber-600 dark:bg-amber-900/40 dark:text-amber-400' => $alert['severity'] === 'warning',
                            'bg-blue-100 text-blue-600 dark:bg-blue-900/40 dark:text-blue-400' => $alert['severity'] === 'info',
                        ])>
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                @if ($alert['severity'] === 'danger')
                                    <path d="M8 2l6 11H2z"/><path d="M8 6v3M8 11v.01"/>
                                @elseif ($alert['severity'] === 'warning')
                                    <circle cx="8" cy="8" r="6"/><path d="M8 4.5V8l2.5 1.5"/>
                                @else
                                    <circle cx="8" cy="8" r="6"/><path d="M8 5v.01M8 8v3"/>
                                @endif
                            </svg>
                        </span>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $alert['title'] }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">{{ $alert['description'] }}</div>
                        </div>
                        <svg class="text-gray-400 mt-1" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 3l5 5-5 5"/>
                        </svg>
                    </a>
                @endforeach
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
