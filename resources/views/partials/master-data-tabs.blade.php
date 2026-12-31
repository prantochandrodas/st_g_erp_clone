<nav class="md-card md-tabs">
    @foreach ([
        'masters-kind-factory' => 'Company / Factory',
        'masters-kind-floor' => 'Floor',
        'masters-kind-pm' => 'PM / Supervisor',
        'masters-kind-line' => 'Sewing Line',
        'masters-kind-buyer' => 'Buyer',
        'masters-kind-item' => 'Item',
        'masters-kind-merchandiser' => 'Merchandiser',
        'masters-kind-cost' => 'CPM & Working Hour',
        'masters-kind-defaults' => 'Production Defaults',
        'capacity-employees' => 'Employee',
    ] as $slug => $label)
        <a href="{{ url('Master-Data-Setup/' . $slug) }}"
            class="{{ request()->is('Master-Data-Setup/' . $slug) ? 'on' : '' }}">{{ $label }}</a>
    @endforeach
</nav>
