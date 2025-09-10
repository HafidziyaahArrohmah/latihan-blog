// Dark theme chart options
const darkOptions = {
    responsive: true,
    plugins: {
        legend: {
            labels: { color: '#ddd' },
            position: 'bottom'
        }
    },
    scales: {
        x: { ticks: { color: '#ddd' }, grid: { display: false } },
        y: { beginAtZero: true, ticks: { color: '#ddd', stepSize: 1 }, grid: { display: false } }
    }
};

// Donut Chart
const ctx2 = document.getElementById('categoryChart')?.getContext('2d');
if (ctx2) {
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: window.categoryLabels,
            datasets: [{
                data: window.categoryData,
                backgroundColor: [
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)',
                    'rgba(255, 159, 64, 0.7)'
                ],
                borderColor: '#222',
                borderWidth: 2
            }]
        },
        options: { ...darkOptions, cutout: '70%', scales: { x: { display: false }, y: { display: false } } }
    });
}

// Bar Chart
const ctx = document.getElementById('weeklyChart')?.getContext('2d');
if (ctx) {
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: window.chartLabels,
            datasets: [{
                label: 'Jumlah Post',
                data: window.chartData,
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: darkOptions
    });
}
