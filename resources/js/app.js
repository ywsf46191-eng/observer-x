import './bootstrap';
import Chart from 'chart.js/auto';
import Alpine from 'alpinejs';

window.Chart = Chart;
window.Alpine = Alpine;

// Dashboard Response Time Chart
Alpine.data('responseChart', (data = {}) => {

    let chart = null;

    return {

        hasData: false,

        renderChart(period) {

            const currentData = data[period] ?? {};

            const labels = currentData.labels ?? [];
            const values = currentData.values ?? [];

            this.hasData = labels.length > 0 &&
                values.some(value => Number.isFinite(value));

            if (chart) {
                chart.destroy();
                chart = null;
            }

            if (!this.hasData) {
                return;
            }

            this.$nextTick(() => {

                if (chart) {
                    chart.destroy();
                }

                chart = new Chart(this.$refs.canvas, {

                    type: 'line',

                    data: {
                        labels: labels,

                        datasets: [{
                            label: 'Response Time (ms)',
                            data: values,
                            borderColor: '#4F46E5',
                            backgroundColor: 'rgba(79, 70, 229, 0.08)',
                            borderWidth: 3,
                            tension: 0.35,
                            fill: true,
                            pointRadius: 3,
                            pointHoverRadius: 6,
                            pointBackgroundColor: '#4F46E5',
                            pointBorderColor: '#FFFFFF',
                            pointBorderWidth: 2,
                            spanGaps: false,
                        }]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,

                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },

                        plugins: {
                            legend: {
                                display: false,
                            },

                            tooltip: {
                                backgroundColor: '#09081A',
                                padding: 12,
                                cornerRadius: 8,
                            }
                        },

                        scales: {
                            x: {
                                grid: {
                                    display: false,
                                },

                                ticks: {
                                    color: '#94A3B8',
                                    maxTicksLimit: 8,
                                }
                            },

                            y: {
                                beginAtZero: true,

                                grid: {
                                    color: '#F1F5F9',
                                },

                                ticks: {
                                    color: '#94A3B8',

                                    callback: (value) => value + ' ms',
                                }
                            }
                        }
                    }
                });

            });
        },

        destroy() {
            chart?.destroy();
        }
    };
});
// Monitor 30-Day Uptime Chart
Alpine.data('uptimeChart', (data = {}) => {

    let chart = null;

    return {

        hasData: false,

        init() {

            const labels = Object.keys(data);
            const values = Object.values(data);

            this.hasData = values.some(
                value => Number.isFinite(value)
            );

            if (!this.hasData) {
                return;
            }

            const colors = values.map(value => {

                if (value === null) {
                    return 'transparent';
                }

                if (value >= 100) {
                    return '#10B981';
                }

                if (value >= 95) {
                    return '#F59E0B';
                }

                return '#F43F5E';
            });

            this.$nextTick(() => {

                chart = new Chart(this.$refs.uptimeCanvas, {

                    type: 'bar',

                    data: {

                        labels: labels,

                        datasets: [{
                            label: 'Uptime',
                            data: values,
                            backgroundColor: colors,
                            borderRadius: 5,
                            borderSkipped: false,
                            barPercentage: 0.85,
                            categoryPercentage: 0.95,
                            minBarLength: 3,
                        }]
                    },

                    options: {

                        responsive: true,
                        maintainAspectRatio: false,

                        plugins: {

                            legend: {
                                display: false,
                            },

                            tooltip: {

                                backgroundColor: '#09081A',
                                padding: 12,
                                cornerRadius: 8,

                                callbacks: {

                                    label: function (context) {
                                        return 'Uptime: ' +
                                            context.raw + '%';
                                    }
                                }
                            }
                        },

                        scales: {

                            x: {

                                grid: {
                                    display: false,
                                },

                                ticks: {

                                    color: '#94A3B8',
                                    maxTicksLimit: 8,
                                    maxRotation: 0,

                                    callback: function (value) {

                                        const date = this.getLabelForValue(value);

                                        return date.slice(5);
                                    }
                                }
                            },

                            y: {

                                beginAtZero: true,
                                max: 100,

                                grid: {
                                    color: '#F1F5F9',
                                },

                                ticks: {

                                    color: '#94A3B8',
                                    stepSize: 25,

                                    callback: function (value) {
                                        return value + '%';
                                    }
                                }
                            }
                        }
                    }
                });
            });
        },

        destroy() {
            chart?.destroy();
        }
    };
});
Alpine.start();
