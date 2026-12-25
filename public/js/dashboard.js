/**
 * Dashboard - clean business behavior
 * - renders charts
 * - handles filter submit via AJAX
 * - updates KPIs/table/charts in place
 */
(function () {
    'use strict';

    const cfg = window.DASHBOARD_CONFIG || {};
    const labels = cfg.labels || {};
    const initial = cfg.initial || {};

    const $ = (id) => document.getElementById(id);

    const state = { charts: {} };

    function isDark() {
        return document.body.classList.contains('dark-mode');
    }

    function palette() {
        const dark = isDark();
        return {
            text: dark ? '#d7dde7' : '#374151',
            muted: dark ? '#9aa3b2' : '#6b7280',
            grid: dark ? 'rgba(255,255,255,0.08)' : 'rgba(17, 24, 39, 0.08)',
            gridLight: dark ? 'rgba(255,255,255,0.05)' : 'rgba(17, 24, 39, 0.05)',
            primary: dark ? '#6ea0ff' : '#2b6cbf',
            primaryFill: dark ? 'rgba(110,160,255,0.18)' : 'rgba(43,108,191,0.12)',
            success: dark ? '#5fd6a0' : '#2f9e6f',
            successFill: dark ? 'rgba(95,214,160,0.18)' : 'rgba(47,158,111,0.12)',
            warning: dark ? '#f2c36b' : '#d6a23a',
            tooltipBg: dark ? '#111827' : '#111827',
            tooltipText: '#f9fafb'
        };
    }

    function baseScaleY(p) {
        return {
            beginAtZero: true,
            max: 100,
            ticks: {
                color: p.muted,
                font: { size: 11, family: "'Tajawal', sans-serif" },
                padding: 8,
                callback: (v) => v + '%'
            },
            grid: { color: p.grid, drawBorder: false },
            border: { display: false }
        };
    }

    function baseScaleX(p) {
        return {
            ticks: {
                color: p.muted,
                font: { size: 11, family: "'Tajawal', sans-serif" },
                maxRotation: 0,
                autoSkip: true,
                maxTicksLimit: 8
            },
            grid: { display: false },
            border: { display: false }
        };
    }

    function tooltipConfig(p) {
        return {
            backgroundColor: p.tooltipBg,
            titleColor: p.tooltipText,
            bodyColor: p.tooltipText,
            padding: 10,
            cornerRadius: 6,
            displayColors: true,
            boxWidth: 10,
            boxHeight: 10,
            usePointStyle: false,
            titleFont: { family: "'Tajawal', sans-serif", weight: '600', size: 12 },
            bodyFont: { family: "'Tajawal', sans-serif", size: 12 }
        };
    }

    function buildCharts() {
        if (typeof Chart === 'undefined') return;
        const p = palette();

        Chart.defaults.font.family = "'Tajawal', sans-serif";
        Chart.defaults.color = p.muted;

        // Status doughnut
        const statusEl = $('projectStatusChart');
        if (statusEl) {
            state.charts.status = new Chart(statusEl.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: [labels.active, labels.completed, labels.pending],
                    datasets: [{
                        data: initial.status || [0, 0, 0],
                        backgroundColor: [p.primary, p.success, p.warning],
                        borderWidth: 0,
                        hoverOffset: 4,
                        spacing: 2,
                        borderRadius: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    plugins: {
                        legend: { display: false },
                        tooltip: tooltipConfig(p)
                    },
                    animation: { duration: 400 }
                }
            });
        }

        // Project progress bar
        const progressEl = $('projectProgressChart');
        if (progressEl) {
            const progress = initial.progress || { labels: [], data: [] };
            state.charts.progress = new Chart(progressEl.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: progress.labels || [],
                    datasets: [{
                        label: labels.completion || '%',
                        data: progress.data || [],
                        backgroundColor: p.primary,
                        hoverBackgroundColor: p.primary,
                        borderRadius: 4,
                        borderSkipped: false,
                        maxBarThickness: 42
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            ...tooltipConfig(p),
                            callbacks: {
                                label: (ctx) => `${ctx.parsed.y}%`
                            }
                        }
                    },
                    scales: {
                        y: baseScaleY(p),
                        x: baseScaleX(p)
                    },
                    animation: { duration: 400 }
                }
            });
        }

        // Planned vs actual
        const pvaEl = $('plannedVsActualChart');
        if (pvaEl) {
            const pva = initial.plannedVsActual || { labels: [], planned: [], actual: [] };
            state.charts.pva = new Chart(pvaEl.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: pva.labels || [],
                    datasets: [
                        {
                            label: labels.planned || 'Planned',
                            data: pva.planned || [],
                            backgroundColor: isDark() ? 'rgba(154,163,178,0.35)' : '#d7dce3',
                            hoverBackgroundColor: isDark() ? 'rgba(154,163,178,0.5)' : '#c8ced8',
                            borderRadius: 4,
                            borderSkipped: false,
                            maxBarThickness: 34
                        },
                        {
                            label: labels.actual || 'Actual',
                            data: pva.actual || [],
                            backgroundColor: p.primary,
                            hoverBackgroundColor: p.primary,
                            borderRadius: 4,
                            borderSkipped: false,
                            maxBarThickness: 34
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'end',
                            labels: {
                                color: p.muted,
                                usePointStyle: true,
                                pointStyle: 'rectRounded',
                                boxWidth: 10,
                                boxHeight: 10,
                                padding: 14,
                                font: { size: 11, family: "'Tajawal', sans-serif" }
                            }
                        },
                        tooltip: {
                            ...tooltipConfig(p),
                            callbacks: {
                                label: (ctx) => `${ctx.dataset.label}: ${ctx.parsed.y}%`
                            }
                        }
                    },
                    scales: {
                        y: baseScaleY(p),
                        x: baseScaleX(p)
                    },
                    animation: { duration: 400 }
                }
            });
        }
    }

    function applyChartTheme() {
        const p = palette();
        const status = state.charts.status;
        const progress = state.charts.progress;
        const pva = state.charts.pva;

        if (status) {
            status.data.datasets[0].backgroundColor = [p.primary, p.success, p.warning];
            status.options.plugins.tooltip = tooltipConfig(p);
            status.update('none');
        }
        if (progress) {
            progress.data.datasets[0].backgroundColor = p.primary;
            progress.data.datasets[0].hoverBackgroundColor = p.primary;
            progress.options.scales.y = baseScaleY(p);
            progress.options.scales.x = baseScaleX(p);
            progress.options.plugins.tooltip = { ...tooltipConfig(p), callbacks: { label: (ctx) => `${ctx.parsed.y}%` } };
            progress.update('none');
        }
        if (pva) {
            pva.data.datasets[0].backgroundColor = isDark() ? 'rgba(154,163,178,0.35)' : '#d7dce3';
            pva.data.datasets[0].hoverBackgroundColor = isDark() ? 'rgba(154,163,178,0.5)' : '#c8ced8';
            pva.data.datasets[1].backgroundColor = p.primary;
            pva.data.datasets[1].hoverBackgroundColor = p.primary;
            pva.options.scales.y = baseScaleY(p);
            pva.options.scales.x = baseScaleX(p);
            pva.options.plugins.legend.labels.color = p.muted;
            pva.options.plugins.tooltip = { ...tooltipConfig(p), callbacks: { label: (ctx) => `${ctx.dataset.label}: ${ctx.parsed.y}%` } };
            pva.update('none');
        }
    }

    function setText(id, value) {
        const el = $(id);
        if (el) el.textContent = value;
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function statusLabel(status) {
        const map = { active: labels.active, completed: labels.completed, pending: labels.pending };
        return map[status] || status || '—';
    }

    function updateKPIs(data) {
        setText('projectsCount', data.projectsCount ?? 0);
        setText('completedProjectsCount', data.completedProjectsCount ?? 0);
        setText('teamMembersCount', data.teamMembersCount ?? 0);
        setText('overdueProjectsCount', data.overdueProjectsCount ?? 0);
        setText('overallProgressValue', data.progress ?? 0);
        setText('legendActive', data.activeProjectsCount ?? 0);
        setText('legendCompleted', data.completedProjectsCount ?? 0);
        setText('legendPending', data.pendingProjectsCount ?? 0);

        const total = data.projectsCount ?? 0;
        const completed = data.completedProjectsCount ?? 0;
        const pct = total > 0 ? Math.round((completed / total) * 100) : 0;
        setText('legendCompletion', pct + '%');

        const bar = $('overallProgressBar');
        if (bar) bar.style.width = (data.progress ?? 0) + '%';

        // overdue card accent
        const overdueCard = $('overdueProjectsCount') ? $('overdueProjectsCount').closest('.kpi-card') : null;
        if (overdueCard) {
            overdueCard.classList.toggle('kpi-card--danger', (data.overdueProjectsCount ?? 0) > 0);
        }

        // active pill inside first card
        const projectsCountEl = $('projectsCount');
        if (projectsCountEl) {
            const pill = projectsCountEl.closest('.kpi-card')?.querySelector('.kpi-pill');
            if (pill) pill.textContent = (data.activeProjectsCount ?? 0) + ' ' + (labels.active || '');
        }
    }

    function updateCharts(data) {
        const p = palette();
        if (state.charts.status && data.projectStatusData) {
            state.charts.status.data.datasets[0].data = data.projectStatusData;
            state.charts.status.update();
        }
        if (state.charts.progress && data.projectProgressData) {
            state.charts.progress.data.labels = data.projectProgressData.labels || [];
            state.charts.progress.data.datasets[0].data = data.projectProgressData.data || [];
            state.charts.progress.update();
        }
        if (state.charts.pva && data.plannedVsActualData) {
            state.charts.pva.data.labels = data.plannedVsActualData.labels || [];
            state.charts.pva.data.datasets[0].data = data.plannedVsActualData.planned || [];
            state.charts.pva.data.datasets[1].data = data.plannedVsActualData.actual || [];
            state.charts.pva.update();
        }
    }

    function updateTable(projects) {
        const tbody = $('projectsTableBody');
        if (!tbody) return;
        const list = projects || [];
        setText('projectsTableCount', list.length);

        if (!list.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="empty-row">
                        <div class="empty-state">
                            <i class="fas fa-folder-open"></i>
                            <span>${escapeHtml(labels.noProjects || 'No projects found')}</span>
                        </div>
                    </td>
                </tr>`;
            return;
        }

        const rows = list.map((p) => {
            const name = escapeHtml(p.name || '');
            const start = p.start_date || '—';
            const end = p.end_date || '—';
            const prog = Number(p.progress || 0);
            const st = escapeHtml(p.status || '');
            const url = (cfg.endpoint ? cfg.endpoint.replace(/\/dashboard$/, '') : '') + '/projects/' + encodeURIComponent(p.id);
            return `
                <tr>
                    <td class="td-name"><a href="${url}" class="project-link">${name}</a></td>
                    <td class="td-date">${escapeHtml(start)}</td>
                    <td class="td-date">${escapeHtml(end)}</td>
                    <td>
                        <div class="progress-cell">
                            <div class="progress-track"><div class="progress-fill" style="width:${prog}%"></div></div>
                            <span class="progress-num">${prog}%</span>
                        </div>
                    </td>
                    <td><span class="status-pill status-pill--${st}">${escapeHtml(statusLabel(p.status))}</span></td>
                    <td class="td-action">
                        <a class="table-action" href="${url}" title="${escapeHtml(labels.view || 'View')}">
                            <i class="fas fa-arrow-up-right-from-square"></i>
                        </a>
                    </td>
                </tr>`;
        }).join('');
        tbody.innerHTML = rows;
    }

    function validateDateRange() {
        const input = $('date_range');
        const err = $('dateRangeError');
        if (!input) return true;
        const raw = input.value.trim();
        input.classList.remove('is-invalid');
        if (err) { err.textContent = ''; err.classList.remove('show'); }
        if (raw === '') return true;
        const n = Number(raw);
        if (!Number.isFinite(n) || n < 1 || n > 365) {
            input.classList.add('is-invalid');
            if (err) { err.textContent = labels.invalidDays || 'Enter a number between 1 and 365'; err.classList.add('show'); }
            return false;
        }
        return true;
    }

    function bindFilters() {
        const form = $('filterForm');
        if (!form) return;
        const btn = $('applyFilters');

        // clear validation on input
        const dateInput = $('date_range');
        if (dateInput) {
            dateInput.addEventListener('input', () => {
                dateInput.classList.remove('is-invalid');
                const err = $('dateRangeError');
                if (err) { err.textContent = ''; err.classList.remove('show'); }
            });
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!validateDateRange()) return;

            const original = btn ? btn.innerHTML : '';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = `<span class="dash-spinner"></span><span>${escapeHtml(labels.filtering || 'Loading...')}</span>`;
            }

            try {
                const formData = new FormData(form);
                const params = new URLSearchParams(formData);
                // drop empty values for a clean URL
                [...params.keys()].forEach((k) => { if (!params.get(k)) params.delete(k); });

                const url = (cfg.endpoint || window.location.pathname) + (params.toString() ? '?' + params.toString() : '');
                const res = await fetch(url, {
                    method: 'GET',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });

                if (!res.ok) throw new Error('Network error');
                const data = await res.json();
                if (data.error) throw new Error(data.message || 'Error');

                updateKPIs(data);
                updateCharts(data);
                updateTable(data.projects || []);

                window.history.replaceState({}, '', url);
            } catch (err) {
                console.error('Dashboard filter error:', err);
                // fallback: do a normal navigation so user still gets result
                form.submit();
            } finally {
                if (btn) { btn.disabled = false; btn.innerHTML = original; }
            }
        });
    }

    function observeTheme() {
        // Re-theme charts when dark mode toggles (body class changes)
        const obs = new MutationObserver((mutations) => {
            for (const m of mutations) {
                if (m.attributeName === 'class') { applyChartTheme(); break; }
            }
        });
        obs.observe(document.body, { attributes: true });
    }

    document.addEventListener('DOMContentLoaded', function () {
        // only run when dashboard is present
        if (!$('dashboardShell')) return;
        buildCharts();
        bindFilters();
        observeTheme();
    });
})();
