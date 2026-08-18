<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container mt-4">
    <h3>Monitoring Tren Pasokan & Permintaan</h3>
    <div class="card p-4">
        <canvas id="trenBerasChart"></canvas>
    </div>
</div>

<script>
const ctx = document.getElementById('trenBerasChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'], // Dinamis dari DB
        datasets: [{
            label: 'Permintaan Beras (Ton)',
            data: [120, 150, 140, 160, 170, 155], // Dinamis dari DB
            borderColor: '#27A408',
            tension: 0.3,
            fill: true,
            backgroundColor: 'rgba(39, 164, 8, 0.1)'
        }]
    },
    options: {
        responsive: true,
        plugins: { title: { display: true, text: 'Grafik Monitoring Bulanan' } }
    }
});
</script>