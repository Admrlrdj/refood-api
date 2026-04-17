<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: false }" :class="{ 'dark': darkMode }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Dashboard - RE-FOOD</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap"
        rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background-color 0.3s ease;
        }
    </style>
</head>

<body class="bg-slate-50 dark:bg-slate-900 p-6 md:p-12 text-slate-800 dark:text-slate-100">

    <div class="max-w-5xl mx-auto">
        <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-bold">Analisis Kapasitas Panti</h1>
                <p class="text-slate-500 dark:text-slate-400">Visualisasi daya tampung yayasan penerima bantuan RE-FOOD
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-4">
                <button @click="darkMode = !darkMode"
                    class="p-2 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm hover:ring-2 hover:ring-emerald-500 transition-all">
                    <template x-if="!darkMode">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-orange-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1m0 16v1m9-9h-1M4 9H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z" />
                        </svg>
                    </template>
                    <template x-if="darkMode">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-300" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </template>
                </button>

                <div class="flex items-center gap-2">
                    <select id="chartType"
                        class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 py-2 px-4 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none shadow-sm transition-all">
                        <option value="bar">Bar Chart</option>
                        <option value="line">Line Chart</option>
                        <option value="pie">Pie Chart</option>
                        <option value="doughnut">Doughnut Chart</option>
                    </select>
                    <select id="limitFilter"
                        class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 py-2 px-4 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none shadow-sm transition-all">
                        <option value="5">Top 5</option>
                        <option value="10">Top 10</option>
                        <option value="all">Semua</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 p-8 rounded-3xl shadow-xl border border-slate-200 dark:border-slate-700">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-xl font-bold flex items-center gap-2 text-slate-700 dark:text-slate-200">
                    <span class="w-2 h-6 bg-emerald-500 rounded-full"></span>
                    Kapasitas (Jumlah Orang)
                </h2>
                <div id="statusBadge"
                    class="bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 px-4 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                    Syncing...
                </div>
            </div>

            <div class="relative h-[450px]">
                <canvas id="receiverChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        let receiverChartInstance = null;

        // Fungsi Fetch Data dari API
        async function loadChartData() {
            const limit = document.getElementById('limitFilter').value;
            const type = document.getElementById('chartType').value;

            try {
                const response = await fetch(`/api/chart/receivers?limit=${limit}`);
                const jsonData = await response.json();

                document.getElementById('statusBadge').innerText = `${jsonData.labels.length} Organisasi`;
                renderChart(jsonData.labels, jsonData.data, type);
            } catch (error) {
                console.error('API Error:', error);
                document.getElementById('statusBadge').innerText = 'Error';
            }
        }

        // Fungsi Render Chart
        function renderChart(labels, data, type) {
            const ctx = document.getElementById('receiverChart').getContext('2d');
            const isDark = document.documentElement.classList.contains('dark');

            // Warna tema
            const textColor = isDark ? '#E2E8F0' : '#475569';
            const gridColor = isDark ? 'rgba(226, 232, 240, 0.1)' : 'rgba(71, 85, 105, 0.05)';

            if (receiverChartInstance != null) {
                receiverChartInstance.destroy();
            }

            const backgroundColors = [
                'rgba(16, 185, 129, 0.8)', 'rgba(59, 130, 246, 0.8)', 'rgba(249, 115, 22, 0.8)',
                'rgba(139, 92, 246, 0.8)', 'rgba(236, 72, 153, 0.8)', 'rgba(20, 184, 166, 0.8)'
            ];

            receiverChartInstance = new Chart(ctx, {
                type: type,
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Daya Tampung',
                        data: data,
                        backgroundColor: type === 'bar' || type === 'line' ? 'rgba(16, 185, 129, 0.7)' :
                            backgroundColors,
                        borderColor: '#10B981',
                        borderWidth: 2,
                        borderRadius: type === 'bar' ? 10 : 0,
                        fill: type === 'line',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: (type === 'pie' || type === 'doughnut'),
                            labels: {
                                color: textColor,
                                font: {
                                    family: 'Plus Jakarta Sans',
                                    weight: '600'
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: isDark ? '#1E293B' : '#FFFFFF',
                            titleColor: isDark ? '#F8FAFC' : '#1E293B',
                            bodyColor: isDark ? '#CBD5E1' : '#475569',
                            borderColor: '#10B981',
                            borderWidth: 1,
                            padding: 12,
                            cornerRadius: 12
                        }
                    },
                    scales: type === 'bar' || type === 'line' ? {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: gridColor
                            },
                            ticks: {
                                color: textColor,
                                font: {
                                    weight: '600'
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: textColor,
                                font: {
                                    weight: '600'
                                }
                            }
                        }
                    } : {}
                }
            });
        }

        // Event Listeners
        document.getElementById('limitFilter').addEventListener('change', loadChartData);
        document.getElementById('chartType').addEventListener('change', loadChartData);

        // Watcher untuk perubahan tema (Dark/Light) agar chart ikut update warna teksnya
        const observer = new MutationObserver(() => loadChartData());
        observer.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['class']
        });

        // Load Pertama
        loadChartData();
    </script>

</body>

</html>
