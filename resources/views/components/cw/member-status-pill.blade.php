@props(['status'])
{{-- Alpine member-status pill; `status` is a JS expression resolving to the status string. --}}
<span x-data
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="{
        'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500': ({{ $status }}) === 'ativo',
        'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500': ({{ $status }}) === 'inadimplente',
        'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300': ({{ $status }}) === 'pausado',
    }">
    <span class="h-1.5 w-1.5 rounded-full"
        :class="{
            'bg-success-500': ({{ $status }}) === 'ativo',
            'bg-error-500': ({{ $status }}) === 'inadimplente',
            'bg-gray-400': ({{ $status }}) === 'pausado',
        }"></span>
    <span x-text="$t('memberStatuses.' + ({{ $status }}))"></span>
</span>
