import Chart from 'chart.js/auto';

// Draws every <canvas data-chart="..."> on the page.
function renderCharts() {
    document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
        if (Chart.getChart(canvas)) return; // already drawn
        new Chart(canvas, JSON.parse(canvas.dataset.chart));
    });
}

// Run on first load, and again after each wire:navigate page change.
renderCharts();
document.addEventListener('livewire:navigated', renderCharts);