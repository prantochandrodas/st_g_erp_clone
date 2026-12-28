<nav class="md-card md-tabs">
    @foreach ([
        'masters-kind-accholder' => 'A/C Holder',
        'masters-kind-pbuyer' => 'Buyer',
        'masters-kind-buyerdept' => 'Buyer Department',
        'masters-kind-company' => 'Company',
        'masters-kind-currency' => 'Currency',
        'masters-kind-gmtitem' => 'GMT Item',
        'masters-kind-localagent' => 'Local Agent',
        'masters-kind-orderprocess' => 'Order Process',
        'masters-kind-ordertype' => 'Order Type',
        'masters-kind-pack' => 'Pack Type',
        'masters-kind-payterm' => 'Pay Term',
        'masters-kind-season' => 'Season',
        'masters-kind-seasonyear' => 'Season Year',
        'masters-kind-uom' => 'UOM',
        'masters-kind-washprocess' => 'Wash Process',
    ] as $slug => $label)
        <a href="{{ url('Merchandising-Masters/' . $slug) }}"
            class="{{ request()->is('Merchandising-Masters/' . $slug) ? 'on' : '' }}">{{ $label }}</a>
    @endforeach
</nav>
