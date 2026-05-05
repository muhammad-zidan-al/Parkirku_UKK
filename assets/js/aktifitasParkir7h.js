// Integrasi Data Tren 7 hari terakhir
const ctx = document.getElementById('parkingChart').getContext('2d');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels_tren,
        datasets: [{
            label: "Total Kendaraan Masuk",
            data: data_tren,
            borderColor: '#4e73df',
            backgroundColor: 'rgba(78, 115, 223, 0.05)',
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1,
                    callback: function(value) {
                        if (value % 1 === 0) {
                            return value;
                        }
                    }
                }
            }
        }
    }
});