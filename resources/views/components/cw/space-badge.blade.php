@props(['status'])
{{-- Alpine space-status badge; `status` is a JS expression resolving to the status string. --}}
<span x-data
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="{
        'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500': ({{ $status }}) === 'livre',
        'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500': ({{ $status }}) === 'ocupado',
        'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400': ({{ $status }}) === 'reservado',
        'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300': ({{ $status }}) === 'manutencao',
    }">
    <span class="h-1.5 w-1.5 rounded-full"
        :class="{
            'bg-success-500': ({{ $status }}) === 'livre',
            'bg-error-500': ({{ $status }}) === 'ocupado',
            'bg-brand-500': ({{ $status }}) === 'reservado',
            'bg-gray-400': ({{ $status }}) === 'manutencao',
        }"></span>
    <span x-text="$t('spaceStatuses.' + ({{ $status }}))"></span>
</span>
