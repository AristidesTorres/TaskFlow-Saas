import Chart from 'chart.js/auto';

document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.querySelector('[data-chart-tasks-by-status]');

    if (!canvas) {
        return;
    }

    const dataset = JSON.parse(canvas.dataset.chart ?? '{}');

    new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: dataset.labels || [],
            datasets: [
                {
                    data: dataset.values || [],
                    backgroundColor: ['#818cf8', '#34d399', '#fbbf24', '#fb7185', '#38bdf8'],
                    borderWidth: 0,
                },
            ],
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
            },
        },
    });
});
