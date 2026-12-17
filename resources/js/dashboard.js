import Chart from 'chart.js/auto';

document.addEventListener('DOMContentLoaded', () => {
    const jurusanCanvas = document.getElementById('chartJurusan');
    const angkatanCanvas = document.getElementById('chartAngkatan');

    if (jurusanCanvas) {
        new Chart(jurusanCanvas, {
            type: 'bar',
            data: {
                labels: JSON.parse(jurusanCanvas.dataset.labels),
                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: JSON.parse(jurusanCanvas.dataset.values),
                    backgroundColor: '#0d9488',
                }],
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
            },
        });
    }

    if (angkatanCanvas) {
        new Chart(angkatanCanvas, {
            type: 'line',
            data: {
                labels: JSON.parse(angkatanCanvas.dataset.labels),
                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: JSON.parse(angkatanCanvas.dataset.values),
                    borderColor: '#0d9488',
                    backgroundColor: 'rgba(13, 148, 136, 0.1)',
                    tension: 0.3,
                    fill: true,
                }],
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
            },
        });
    }
});