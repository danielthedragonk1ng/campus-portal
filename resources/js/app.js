import './bootstrap';
import Chart from 'chart.js/auto';

document.addEventListener("DOMContentLoaded", function() {
    const ipkCtx = document.getElementById('ipkChart');
    const gradeCtx = document.getElementById('gradeChart');

    if (ipkCtx) {
        window.ipkChart = new Chart(ipkCtx, {
            type: 'line',
            data: {
                labels: ['1', '2', '3', '4', '5', '6', '7', '8'],
                datasets: [{
                    label: 'IPK',
                    data: [3.4, 3.6, 3.7, 3.8, 3.75, 3.85, 3.9, 3.92],
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59,130,246,0.2)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true, max: 4 }
                },
                plugins: {
                    legend: { labels: { color: getTextColor() } }
                }
            }
        });
    }

    if (gradeCtx) {
        window.gradeChart = new Chart(gradeCtx, {
            type: 'doughnut',
            data: {
                labels: ['A', 'B', 'C', 'D'],
                datasets: [{
                    label: 'Distribusi Nilai',
                    data: [45, 35, 15, 5],
                    backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444'],
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { labels: { color: getTextColor() } }
                }
            }
        });
    }

    // 🔄 Update chart colors when dark mode changes
    const darkModeToggle = document.querySelector('#darkModeToggle');
    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', () => {
            setTimeout(() => {
                if (window.ipkChart) window.ipkChart.options.plugins.legend.labels.color = getTextColor();
                if (window.gradeChart) window.gradeChart.options.plugins.legend.labels.color = getTextColor();
                if (window.ipkChart) window.ipkChart.update();
                if (window.gradeChart) window.gradeChart.update();
            }, 200);
        });
    }
});

function getTextColor() {
    return document.documentElement.classList.contains('dark') ? '#e5e7eb' : '#1f2937';
}
