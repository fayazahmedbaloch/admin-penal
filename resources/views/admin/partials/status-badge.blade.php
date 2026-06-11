@php
    $map = [
        'pending' => ['label' => 'Pending', 'class' => 'warning'],
        'in_production' => ['label' => 'In Production', 'class' => 'info'],
        'completed' => ['label' => 'Completed', 'class' => 'success'],
        'picked_up' => ['label' => 'Picked Up', 'class' => 'secondary'],
    ];
    $s = $status ?? 'pending';
    $cfg = $map[$s] ?? ['label' => ucfirst(str_replace('_',' ', $s)), 'class' => 'secondary'];
@endphp
<span class="badge bg-{{ $cfg['class'] }}">{{ $cfg['label'] }}</span>
