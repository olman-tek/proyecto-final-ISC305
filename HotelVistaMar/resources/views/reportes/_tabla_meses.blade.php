<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mes</th>
                    <th class="text-end">Facturas</th>
                    <th class="text-end">Subtotal</th>
                    <th class="text-end">ISV 15%</th>
                    <th class="text-end">Tasa turística 4%</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($meses as $m)
                    <tr @class(['text-muted' => $m['facturas'] === 0])>
                        <td>{{ $m['mes'] }}</td>
                        <td class="text-end">{{ $m['facturas'] }}</td>
                        <td class="text-end">L {{ number_format($m['subtotal'], 2) }}</td>
                        <td class="text-end">L {{ number_format($m['isv'], 2) }}</td>
                        <td class="text-end">L {{ number_format($m['tasa'], 2) }}</td>
                        <td class="text-end">L {{ number_format($m['total'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td>Total {{ $anio }}</td>
                    <td class="text-end">{{ $totales['facturas'] }}</td>
                    <td class="text-end">L {{ number_format($totales['subtotal'], 2) }}</td>
                    <td class="text-end">L {{ number_format($totales['isv'], 2) }}</td>
                    <td class="text-end">L {{ number_format($totales['tasa'], 2) }}</td>
                    <td class="text-end">L {{ number_format($totales['total'], 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
