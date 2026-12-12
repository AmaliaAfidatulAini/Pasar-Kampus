(() => {
	/* A static .js cannot run PHP: the endpoint arrives on the section's
	   data-query-url, the same way the admin tables pass route('.../get'). */
	const adminDashboardEndpoint = document.getElementById('view-dashboard').dataset.queryUrl;
	const campusPalette = ['#1D356D', '#2563EB', '#0F766E', '#D97706', '#7C3AED', '#B91C1C', '#475569'];

	const periodSelect = document.getElementById('adminTrendPeriod');
	const categorySelect = document.getElementById('adminTrendCategory');
	const campusCanvas = document.getElementById('adminCampusChart');
	const campusChartArea = document.getElementById('adminCampusChartArea');
	const campusLegend = document.getElementById('adminCampusLegend');
	const campusEmpty = document.getElementById('adminCampusEmpty');
	const activityList = document.getElementById('adminActivityList');
	const trendCanvas = document.getElementById('adminTrendChart');

	let campusChart = null;
	let trendChart = null;
	let categoriesBuilt = false;

	/* Bootstrap's tooltip/legend classes and the pk palette are read from the
	   same custom properties admin.css declares, so colours stay in one place. */
	const adminColor = name => getComputedStyle(document.documentElement).getPropertyValue(name).trim();

	const formatBucket = bucket => {
		const options = periodSelect.value === 'year'
			? { month: 'short', year: 'numeric' }
			: { day: 'numeric', month: 'short' };
		return new Date(bucket + 'T00:00:00').toLocaleDateString('id-ID', options);
	};

	const fetchJson = async url => {
		const response = await fetch(url, { headers: { Accept: 'application/json' }, cache: 'no-store' });
		if (!response.ok) throw new Error('HTTP ' + response.status);
		return response.json();
	};

	const renderStats = stats => {
		document.querySelectorAll('[data-stat]').forEach(node => {
			node.textContent = String(stats[node.dataset.stat] ?? 0);
		});
	};

	const renderCampus = campus => {
		if (campus.length === 0) {
			campusChartArea.classList.add('d-none');
			campusEmpty.classList.remove('d-none');
			return;
		}
		campusChartArea.classList.remove('d-none');
		campusEmpty.classList.add('d-none');

		const labels = campus.map(row => row.campus);
		const totals = campus.map(row => Number(row.total));
		const colors = labels.map((_, index) => campusPalette[index % campusPalette.length]);
		const total = totals.reduce((sum, value) => sum + value, 0);

		campusLegend.innerHTML = labels.map((label, index) => {
			const percent = total > 0 ? Math.round(totals[index] / total * 100) : 0;
			return '<li class="admin-campus-legend-item">'
				+ '<span class="admin-campus-legend-name"><span class="admin-campus-legend-swatch" style="--campus-color: ' + esc(colors[index]) + '" aria-hidden="true"></span>' + esc(label) + '</span>'
				+ '<strong>' + esc(String(totals[index])) + ' <span class="admin-campus-legend-percent">' + esc(String(percent)) + '%</span></strong>'
				+ '</li>';
		}).join('');

		if (campusChart) {
			campusChart.data.labels = labels;
			campusChart.data.datasets[0].data = totals;
			campusChart.data.datasets[0].backgroundColor = colors;
			campusChart.update();
			return;
		}

		campusChart = new Chart(campusCanvas, {
			type: 'pie',
			data: {
				labels: labels,
				datasets: [{
					data: totals,
					backgroundColor: colors,
					borderColor: '#FFFFFF',
					borderWidth: 2,
					hoverOffset: 5
				}]
			},
			options: {
				responsive: true,
				maintainAspectRatio: false,
				plugins: {
					legend: { display: false },
					tooltip: {
						callbacks: {
							label(context) {
								const sum = context.dataset.data.reduce((acc, value) => acc + value, 0);
								const percent = sum > 0 ? Math.round(context.raw / sum * 100) : 0;
								return ` ${context.label}: ${context.raw} (${percent}%)`;
							}
						}
					}
				}
			}
		});
	};

	const renderTrend = rows => {
		const labels = rows.map(row => formatBucket(row.bucket));
		const posted = rows.map(row => Number(row.posted));
		const invoiced = rows.map(row => Number(row.invoiced));

		if (trendChart) {
			trendChart.data.labels = labels;
			trendChart.data.datasets[0].data = posted;
			trendChart.data.datasets[1].data = invoiced;
			trendChart.update();
			return;
		}

		trendChart = new Chart(trendCanvas, {
			type: 'line',
			data: {
				labels: labels,
				datasets: [
					{
						label: 'Barang ditambahkan',
						data: posted,
						borderColor: adminColor('--admin-primary'),
						backgroundColor: adminColor('--admin-primary'),
						borderWidth: 2,
						tension: 0.3,
						pointRadius: 3,
						pointHoverRadius: 5
					},
					{
						label: 'Invoice dibuat',
						data: invoiced,
						borderColor: adminColor('--admin-success'),
						backgroundColor: adminColor('--admin-success'),
						borderWidth: 2,
						tension: 0.3,
						pointRadius: 3,
						pointHoverRadius: 5
					}
				]
			},
			options: {
				responsive: true,
				maintainAspectRatio: false,
				interaction: { mode: 'index', intersect: false },
				plugins: { legend: { position: 'bottom' } },
				/* `suggestedMax` keeps five levels (0–4) on the axis when the
				   counts are tiny, so a flat near-zero line still reads as a chart. */
				scales: { y: { beginAtZero: true, suggestedMax: 4, ticks: { precision: 0 } } }
			}
		});
	};

	const renderActivity = rows => {
		activityList.innerHTML = rows.length === 0
			? '<tr><td class="dt-empty" colspan="5">Belum ada aktivitas untuk ditampilkan.</td></tr>'
			: rows.map((row, index) => '<tr>'
				+ '<td>' + (index + 1) + '</td>'
				+ '<td><span class="badge ' + logTypeClasses[row.type] + '">' + esc(row.type) + '</span></td>'
				+ '<td>' + esc(row.label) + '</td>'
				+ '<td class="text-start">' + esc(row.detail) + '</td>'
				+ '<td class="text-end">' + esc(formatDateTime(row.happened_at)) + '</td>'
				+ '</tr>').join('');
	};

	const renderCategories = rows => {
		if (categoriesBuilt) return;
		rows.forEach(row => {
			const option = document.createElement('option');
			option.value = String(row.id);
			option.textContent = row.name;
			categorySelect.append(option);
		});
		categoriesBuilt = true;
	};

	const loadOverview = async () => {
		const payload = await fetchJson(adminDashboardEndpoint + '?query=overview');
		renderStats(payload.stats);
		renderCampus(payload.campus);
		renderActivity(payload.activity);
		renderCategories(payload.categories);
	};

	const loadTrend = async () => {
		const params = new URLSearchParams({
			query: 'trend',
			period: periodSelect.value,
			category: categorySelect.value
		});
		const payload = await fetchJson(adminDashboardEndpoint + '?' + params.toString());
		renderTrend(payload.trend);
	};

	const refresh = async () => {
		try {
			await loadOverview();
		} catch (error) {
			console.error('Dashboard overview gagal dimuat.', error);
		}
		try {
			await loadTrend();
		} catch (error) {
			console.error('Tren aktivitas gagal dimuat.', error);
		}
	};

	document.addEventListener('DOMContentLoaded', () => {
		refresh();
		periodSelect.addEventListener('change', () => {
			loadTrend().catch(error => console.error('Tren aktivitas gagal dimuat.', error));
		});
		categorySelect.addEventListener('change', () => {
			loadTrend().catch(error => console.error('Tren aktivitas gagal dimuat.', error));
		});
		window.setInterval(refresh, 10000);
	});
})();
