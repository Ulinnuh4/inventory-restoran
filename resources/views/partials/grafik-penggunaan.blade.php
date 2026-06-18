<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-semibold mb-0">Grafik Penggunaan Bahan</h6>
    <div class="btn-group btn-group-sm" role="group">
        <button type="button" class="btn btn-accent" id="btnBulanan">Bulanan</button>
        <button type="button" class="btn btn-outline-secondary" id="btnHarian">Harian</button>
    </div>
</div>
<canvas id="chartPenggunaan" height="110"></canvas>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const dataBulanan = {
        labels: @json($chart['bulanan']['labels']),
        data:   @json($chart['bulanan']['data']),
    };
    const dataHarian = {
        labels: @json($chart['harian']['labels']),
        data:   @json($chart['harian']['data']),
    };

    const ctx = document.getElementById('chartPenggunaan');
    let chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: dataBulanan.labels,
            datasets: [{
                label: 'Total Pemakaian',
                data: dataBulanan.data,
                backgroundColor: '#e07b39',
                borderRadius: 6,
                maxBarThickness: 48,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    function setMode(mode) {
        const src = (mode === 'harian') ? dataHarian : dataBulanan;
        chart.data.labels = src.labels;
        chart.data.datasets[0].data = src.data;
        chart.update();

        const btnB = document.getElementById('btnBulanan');
        const btnH = document.getElementById('btnHarian');
        if (mode === 'harian') {
            btnH.className = 'btn btn-accent';
            btnB.className = 'btn btn-outline-secondary';
        } else {
            btnB.className = 'btn btn-accent';
            btnH.className = 'btn btn-outline-secondary';
        }
    }

    document.getElementById('btnBulanan').addEventListener('click', () => setMode('bulanan'));
    document.getElementById('btnHarian').addEventListener('click', () => setMode('harian'));
</script>
@endpush