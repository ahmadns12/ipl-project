@props(['status', 'forSeller' => false])
@php
    $map = [
        'pending_payment' => ['label' => 'Menunggu Pembayaran', 'class' => 'bg-amber-100 text-amber-800'],
        'paid'            => ['label' => $forSeller ? 'Perlu Dikirim' : 'Dibayar', 'class' => 'bg-blue-100 text-blue-800'],
        'shipped'         => ['label' => 'Dikirim', 'class' => 'bg-indigo-100 text-indigo-800'],
        'completed'       => ['label' => 'Selesai', 'class' => 'bg-green-100 text-green-800'],
        'cancelled'       => ['label' => 'Dibatalkan', 'class' => 'bg-red-100 text-red-800'],
    ];
    $item = $map[$status] ?? ['label' => ucfirst(str_replace('_', ' ', (string) $status)), 'class' => 'bg-gray-100 text-gray-800'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ' . $item['class']]) }}>
    {{ $item['label'] }}
</span>
