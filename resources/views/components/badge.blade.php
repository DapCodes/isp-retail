@props(['status'])

@php
    $status = strtolower($status ?? '');
    $map = [
        'active'      => ['label' => 'Active', 'dot' => 'bg-[var(--good)]'],
        'paid'        => ['label' => 'Paid', 'dot' => 'bg-[var(--good)]'],
        'closed'      => ['label' => 'Closed', 'dot' => 'bg-gray-400'],
        'suspended'   => ['label' => 'Suspended', 'dot' => 'bg-[var(--warn)]'],
        'unpaid'      => ['label' => 'Unpaid', 'dot' => 'bg-[var(--warn)]'],
        'open'        => ['label' => 'Open', 'dot' => 'bg-[var(--signal)]'],
        'in_progress' => ['label' => 'In Progress', 'dot' => 'bg-[var(--signal)]'],
        'terminated'  => ['label' => 'Terminated', 'dot' => 'bg-red-500'],
        'overdue'     => ['label' => 'Overdue', 'dot' => 'bg-red-500'],
    ];
    $item = $map[$status] ?? ['label' => ucfirst($status), 'dot' => 'bg-gray-400'];
@endphp

<span class="inline-flex items-center gap-1.5 px-2 py-1 border-2 border-[var(--ink)] font-mono-tech text-[10px] uppercase tracking-wide whitespace-nowrap">
    <span class="w-1.5 h-1.5 rounded-full {{ $item['dot'] }}"></span>{{ $item['label'] }}
</span>
