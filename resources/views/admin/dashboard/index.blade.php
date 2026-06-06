@extends('layouts.admin')
@section('title', 'Tableau de bord')

@section('content')
{{-- KPI Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="kpi-card" style="background:linear-gradient(135deg,#1a3c5e,#2563a8)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-value">{{ $totalProducts }}</div>
                    <div class="kpi-label">Produits actifs</div>
                </div>
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card" style="background:linear-gradient(135deg,#065f46,#059669)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-value">{{ number_format($totalStockValue, 0, '.', ' ') }}</div>
                    <div class="kpi-label">Valeur stock (MAD)</div>
                </div>
                <i class="bi bi-currency-dollar"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card" style="background:linear-gradient(135deg,#92400e,#d97706)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-value">{{ number_format($entriesThisMonth, 0, '.', ' ') }}</div>
                    <div class="kpi-label">Entrées ce mois (MAD)</div>
                </div>
                <i class="bi bi-arrow-down-circle"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card" style="background:linear-gradient(135deg,#7f1d1d,#dc2626)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="kpi-value">{{ $lowStockCount }}</div>
                    <div class="kpi-label">Produits stock bas</div>
                </div>
                <i class="bi bi-exclamation-triangle"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- Graphique mouvements --}}
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bar-chart me-2 text-primary"></i>Mouvements des 30 derniers jours</span>
            </div>
            <div class="card-body">
                <canvas id="movementsChart" height="100"></canvas>
            </div>
        </div>
    </div>
    {{-- Stock par catégorie --}}
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-pie-chart me-2 text-primary"></i>Valeur par catégorie
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Produits stock bas --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-triangle text-warning me-2"></i>Produits stock bas / rupture</span>
                <a href="{{ route('admin.products.index', ['status' => 'low']) }}" class="btn btn-sm btn-outline-warning">Voir tout</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Produit</th><th>Catégorie</th><th class="text-center">Stock</th><th class="text-center">Min</th></tr></thead>
                    <tbody>
                        @forelse($lowStockProducts as $product)
                        <tr>
                            <td>
                                <a href="{{ route('admin.products.show', $product) }}" class="text-decoration-none fw-semibold">
                                    {{ $product->name }}
                                </a>
                            </td>
                            <td><span class="badge bg-light text-dark">{{ $product->category->name ?? '—' }}</span></td>
                            <td class="text-center">
                                <span class="badge badge-stock-{{ $product->stock_status }}">{{ $product->quantity }}</span>
                            </td>
                            <td class="text-center text-muted">{{ $product->min_stock }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Aucun produit en stock bas</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {{-- Derniers mouvements --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock-history me-2 text-primary"></i>Derniers mouvements
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Produit</th><th class="text-center">Type</th><th class="text-center">Qté</th><th>Date</th></tr></thead>
                    <tbody>
                        @forelse($recentMovements as $mv)
                        <tr>
                            <td class="fw-semibold" style="max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                                {{ $mv->product->name ?? '—' }}
                            </td>
                            <td class="text-center">
                                <span class="badge bg-{{ $mv->type_badge_class }}">{{ $mv->type_label }}</span>
                            </td>
                            <td class="text-center">{{ $mv->quantity }}</td>
                            <td class="text-muted small">{{ $mv->created_at->format('d/m H:i') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Aucun mouvement</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const labels  = @json($chartLabels);
const entries = @json($chartEntries);
const exits   = @json($chartExits);

new Chart(document.getElementById('movementsChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [
            { label: 'Entrées', data: entries, backgroundColor: 'rgba(37,99,168,0.7)', borderRadius: 4 },
            { label: 'Sorties', data: exits,   backgroundColor: 'rgba(220,38,38,0.7)',  borderRadius: 4 },
        ]
    },
    options: { responsive: true, plugins: { legend: { position: 'top' } }, scales: { x: { grid: { display: false } } } }
});

const catData = @json($stockByCategory);
new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: catData.map(c => c.name),
        datasets: [{ data: catData.map(c => c.stock_value), borderWidth: 2 }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } } }
});
</script>
@endpush