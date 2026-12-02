import { BarController, BarElement, CategoryScale, Chart, Legend, LinearScale, Tooltip } from 'chart.js';

Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip, Legend);

const rupiah = (value) => `Rp ${Number(value).toLocaleString('id-ID')}`;

const compact = (value) => {
  const abs = Math.abs(value);
  if (abs >= 1e9) return `${(value / 1e9).toLocaleString('id-ID', { maximumFractionDigits: 1 })} M`;
  if (abs >= 1e6) return `${(value / 1e6).toLocaleString('id-ID', { maximumFractionDigits: 1 })} jt`;
  if (abs >= 1e3) return `${(value / 1e3).toLocaleString('id-ID', { maximumFractionDigits: 0 })} rb`;
  return String(value);
};

export function renderChart(canvas) {
  const data = JSON.parse(canvas.dataset.chart);

  new Chart(canvas, {
    type: 'bar',
    data: {
      labels: data.labels,
      datasets: [
        { label: 'Pemasukan', data: data.income, backgroundColor: '#00772a', borderRadius: 6 },
        { label: 'Pengeluaran', data: data.expense, backgroundColor: '#b42318', borderRadius: 6 },
      ],
    },
    options: {
      maintainAspectRatio: false,
      plugins: {
        legend: { position: 'bottom' },
        tooltip: { callbacks: { label: (context) => `${context.dataset.label}: ${rupiah(context.parsed.y)}` } },
      },
      scales: {
        y: { beginAtZero: true, ticks: { callback: (value) => compact(value) } },
      },
    },
  });
}
