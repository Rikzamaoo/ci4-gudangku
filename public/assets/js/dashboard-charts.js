/**
 * Gudangku Dashboard Charts (Chart.js)
 * - Grouped Pill-Bar Chart (Barang Masuk vs Barang Keluar) with Obsidian Tooltip
 * - Concentric Radial Arc Chart (Status Stok: Normal, Low Stock, Out of Stock)
 */
window.gkInitDashboardCharts = (skipAnimation = false) => {
  if (typeof Chart === 'undefined') return;

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const animDuration = (prefersReducedMotion || skipAnimation) ? 0 : 450;

  const styles = getComputedStyle(document.documentElement);
  const tok = (name, fallback) => styles.getPropertyValue(name).trim() || fallback;

  const colorPrimary = tok('--gk-primary', '#3B4DF0');
  const colorPrimaryHover = tok('--gk-primary-hover', '#2E3ED9');
  const colorObsidian = tok('--gk-surface-obsidian', '#12151C');
  const colorObsidianMuted = tok('--gk-obsidian-muted', '#94A3B8');
  const colorMutedBar = tok('--gk-chart-muted', '#E2E6F0');
  const colorMutedBarHover = tok('--gk-chart-muted-hover', '#CBD2E3');
  const colorTrack = tok('--gk-chart-track', '#EEF1F7');
  const colorGrid = tok('--gk-chart-grid', '#EEF1F7');
  const colorTick = tok('--gk-chart-tick', '#60687C');
  const colorWarning = tok('--gk-warning-icon', '#D97706');
  const colorDanger = tok('--gk-danger', '#DC2626');

  Chart.defaults.font.family = "'Plus Jakarta Sans', 'Inter', sans-serif";
  Chart.defaults.color = colorTick;

  // 1. Grouped Pill-Bar Chart (Pergerakan Transaksi)
  const barCanvas = document.getElementById('gkTransactionsChart');
  const barDataNode = document.getElementById('gkChartData');

  if (barCanvas && barDataNode) {
    let payload = {
      labels: ['Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
      stockIn: [0, 0, 0, 0, 0, 0, 0],
      stockOut: [0, 0, 0, 0, 0, 0, 0],
    };

    try {
      payload = JSON.parse(barDataNode.textContent || '{}');
    } catch (e) {
      // fallback to defaults
    }

    const barChart = new Chart(barCanvas, {
      type: 'bar',
      data: {
        labels: payload.labels,
        datasets: [
          {
            label: 'Barang Keluar',
            data: payload.stockOut,
            backgroundColor: colorMutedBar,
            hoverBackgroundColor: colorMutedBarHover,
            borderRadius: 4,
            borderSkipped: 'bottom',
            barPercentage: 0.64,
            categoryPercentage: 0.56,
          },
          {
            label: 'Barang Masuk',
            data: payload.stockIn,
            backgroundColor: colorPrimary,
            hoverBackgroundColor: colorPrimaryHover,
            borderRadius: 4,
            borderSkipped: 'bottom',
            barPercentage: 0.64,
            categoryPercentage: 0.56,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: {
          duration: animDuration,
          easing: 'easeOutQuart',
        },
        interaction: {
          mode: 'index',
          intersect: false,
        },
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: colorObsidian,
            titleColor: colorObsidianMuted,
            bodyColor: '#FFFFFF',
            padding: { top: 8, right: 12, bottom: 8, left: 12 },
            cornerRadius: 8,
            displayColors: true,
            boxWidth: 8,
            boxHeight: 8,
            usePointStyle: true,
            callbacks: {
              label: (ctx) => ` ${ctx.dataset.label}: ${Number(ctx.parsed.y || 0).toLocaleString('id-ID')} Transaksi`,
            },
          },
        },
        scales: {
          x: {
            grid: { display: false },
            border: { display: false },
            ticks: {
              color: colorTick,
              font: { size: 12, weight: '500' },
            },
          },
          y: {
            beginAtZero: true,
            grid: {
              color: colorGrid,
              drawBorder: false,
            },
            border: { display: false, dash: [4, 4] },
            ticks: {
              precision: 0,
              color: colorTick,
              font: { size: 11, weight: '500' },
            },
          },
        },
      },
    });

    // Optional period switch (7 Bulan vs 3 Bulan Terakhir)
    const periodSelect = document.getElementById('gkChartPeriod');
    if (periodSelect) {
      periodSelect.addEventListener('change', () => {
        const val = periodSelect.value;
        if (val === '3m') {
          barChart.data.labels = payload.labels.slice(-3);
          barChart.data.datasets[0].data = payload.stockOut.slice(-3);
          barChart.data.datasets[1].data = payload.stockIn.slice(-3);
        } else {
          barChart.data.labels = payload.labels;
          barChart.data.datasets[0].data = payload.stockOut;
          barChart.data.datasets[1].data = payload.stockIn;
        }
        barChart.update();
      });
    }
  }

  // 2. Concentric Radial Arc Chart (Status Stok)
  const radialCanvas = document.getElementById('gkStockRadialChart');
  const radialDataNode = document.getElementById('gkRadialData');

  if (radialCanvas && radialDataNode) {
    let counts = { normal: 0, low: 0, out: 0 };
    try {
      counts = JSON.parse(radialDataNode.textContent || '{}');
    } catch (e) {
      // fallback
    }

    const total = Math.max(1, (counts.normal || 0) + (counts.low || 0) + (counts.out || 0));
    const hasData = (counts.normal + counts.low + counts.out) > 0;

    const ringData = (val) => {
      if (!hasData) return [0, 100];
      const pct = Math.round((val / total) * 100);
      return [pct, Math.max(0, 100 - pct)];
    };

    new Chart(radialCanvas, {
      type: 'doughnut',
      data: {
        datasets: [
          {
            label: 'Stok Normal',
            data: ringData(counts.normal),
            backgroundColor: [colorPrimary, colorTrack],
            borderWidth: 0,
            borderRadius: 4,
          },
          {
            label: 'Low Stock',
            data: ringData(counts.low),
            backgroundColor: [colorWarning, colorTrack],
            borderWidth: 0,
            borderRadius: 4,
          },
          {
            label: 'Out of Stock',
            data: ringData(counts.out),
            backgroundColor: [colorDanger, colorTrack],
            borderWidth: 0,
            borderRadius: 4,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '48%',
        rotation: -135,
        circumference: 250,
        animation: {
          duration: animDuration,
          easing: 'easeOutQuart',
        },
        plugins: {
          legend: { display: false },
          tooltip: {
            enabled: true,
            backgroundColor: colorObsidian,
            cornerRadius: 8,
            callbacks: {
              label: (ctx) => {
                if (ctx.dataIndex === 1) return null;
                return ` ${ctx.dataset.label}: ${ctx.parsed}%`;
              },
            },
          },
        },
      },
    });
  }
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', window.gkInitDashboardCharts);
} else {
  window.gkInitDashboardCharts();
}
