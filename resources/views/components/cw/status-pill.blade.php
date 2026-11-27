@props(['status'])
{{-- Alpine reservation-status pill; `status` is a JS expression resolving to the status string. --}}
<span x-data
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="{
        'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400': ({{ $status }}) === 'confirmada',
        'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500': ({{ $status }}) === 'em-uso',
        'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500': ({{ $status }}) === 'concluida',
        'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500': ({{ $status }}) === 'cancelada',
    }">
    <span class="h-1.5 w-1.5 rounded-full"
        :class="{
            'bg-brand-500': ({{ $status }}) === 'confirmada',
            'bg-warning-500': ({{ $status }}) === 'em-uso',
            'bg-success-500': ({{ $status }}) === 'concluida',
            'bg-error-500': ({{ $status }}) === 'cancelada',
        }"></span>
    <span x-text="$t('reservationStatuses.' + ({{ $status }}))"></span>
</span>
