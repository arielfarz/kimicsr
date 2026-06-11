document.addEventListener("DOMContentLoaded", function () {
    // Sidebar toggle for mobile devices
    const sidebarCollapse = document.getElementById("sidebarCollapse");
    const sidebar = document.getElementById("sidebar");
    
    if (sidebarCollapse && sidebar) {
        sidebarCollapse.addEventListener("click", function () {
            sidebar.classList.toggle("show");
        });
    }

    // Initialize Chart.js for stock movements if the canvas element exists
    const ctxElement = document.getElementById("stockMovementChart");
    if (ctxElement && typeof chartLabels !== 'undefined' && typeof chartMasuk !== 'undefined' && typeof chartKeluar !== 'undefined') {
        const ctx = ctxElement.getContext('2d');
        
        // Create linear gradients for area fills
        const gradientMasuk = ctx.createLinearGradient(0, 0, 0, 300);
        gradientMasuk.addColorStop(0, 'rgba(16, 185, 129, 0.25)');
        gradientMasuk.addColorStop(1, 'rgba(16, 185, 129, 0.00)');

        const gradientKeluar = ctx.createLinearGradient(0, 0, 0, 300);
        gradientKeluar.addColorStop(0, 'rgba(239, 68, 68, 0.25)');
        gradientKeluar.addColorStop(1, 'rgba(239, 68, 68, 0.00)');

        const isDarkInit = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        const gridColor = isDarkInit ? '#334155' : '#e2e8f0';
        const textColor = isDarkInit ? '#94a3b8' : '#64748b';
        const legendColor = isDarkInit ? '#cbd5e1' : '#64748b';

        window.stockChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [
                    {
                        label: 'Barang Masuk',
                        data: chartMasuk,
                        borderColor: '#10b981',
                        backgroundColor: gradientMasuk,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 7
                    },
                    {
                        label: 'Barang Keluar',
                        data: chartKeluar,
                        borderColor: '#ef4444',
                        backgroundColor: gradientKeluar,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#ef4444',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 7
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            boxWidth: 12,
                            boxHeight: 12,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            color: legendColor,
                            font: {
                                family: "'Inter', sans-serif",
                                size: 12,
                                weight: 500
                            }
                        }
                    },
                    tooltip: {
                        padding: 12,
                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                        titleColor: '#ffffff',
                        bodyColor: '#cbd5e1',
                        borderColor: 'rgba(255, 255, 255, 0.1)',
                        borderWidth: 1,
                        bodyFont: { family: "'Inter', sans-serif", size: 12 },
                        titleFont: { family: "'Inter', sans-serif", weight: 700, size: 13 }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor, drawBorder: false },
                        ticks: { precision: 0, font: { family: "'Inter', sans-serif", size: 11 }, color: textColor }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: "'Inter', sans-serif", size: 11 }, color: textColor }
                    }
                }
            }
        });
    }

    // Auto fade out standard Bootstrap alerts
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Theme toggler logic
    const themeToggleBtn = document.getElementById("theme-toggle");
    if (themeToggleBtn) {
        const themeIcon = themeToggleBtn.querySelector("i");
        
        // Function to update toggle button UI
        function updateToggleIcon(theme) {
            if (theme === 'dark') {
                themeIcon.className = "fa-solid fa-sun fs-5";
                themeToggleBtn.title = "Ubah ke Mode Terang";
            } else {
                themeIcon.className = "fa-solid fa-moon fs-5";
                themeToggleBtn.title = "Ubah ke Mode Gelap";
            }
        }
        
        // Init UI based on current theme
        const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
        updateToggleIcon(currentTheme);
        
        themeToggleBtn.addEventListener("click", function () {
            const newTheme = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            
            // Set theme attributes
            document.documentElement.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            
            // Update toggle UI
            updateToggleIcon(newTheme);
            
            // Update Chart.js if exists
            if (window.stockChart) {
                const isDark = newTheme === 'dark';
                const gridColor = isDark ? '#334155' : '#e2e8f0';
                const textColor = isDark ? '#94a3b8' : '#64748b';
                const legendColor = isDark ? '#cbd5e1' : '#64748b';
                
                window.stockChart.options.scales.y.grid.color = gridColor;
                window.stockChart.options.scales.y.ticks.color = textColor;
                window.stockChart.options.scales.x.ticks.color = textColor;
                if (window.stockChart.options.plugins.legend.labels) {
                    window.stockChart.options.plugins.legend.labels.color = legendColor;
                }
                window.stockChart.update();
            }
        });
    }

    // Counter-up Animation for Dashboard KPIs
    const counters = document.querySelectorAll('.counter-value');
    counters.forEach(counter => {
        const target = parseFloat(counter.getAttribute('data-target'));
        if (isNaN(target)) return;
        const duration = 1000; // 1s
        const startTime = performance.now();
        
        function updateCounter(currentTime) {
            const elapsedTime = currentTime - startTime;
            const progress = Math.min(elapsedTime / duration, 1);
            
            // Easing function: easeOutQuad
            const easeProgress = progress * (2 - progress);
            const value = Math.floor(easeProgress * target);
            
            counter.innerText = value.toLocaleString('id-ID');
            
            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            } else {
                counter.innerText = target.toLocaleString('id-ID');
            }
        }
        requestAnimationFrame(updateCounter);
    });

    // Page load progress bar (NProgress style)
    const links = document.querySelectorAll('a:not([target="_blank"]):not([href^="#"]):not([href^="javascript"]):not(.dropdown-toggle):not([href=""])');
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            if (e.button === 0 && !e.ctrlKey && !e.metaKey && !e.shiftKey) {
                const bar = document.getElementById('top-loading-bar');
                if (bar) {
                    bar.style.opacity = '1';
                    bar.style.width = '30%';
                    setTimeout(() => { bar.style.width = '60%'; }, 200);
                    setTimeout(() => { bar.style.width = '85%'; }, 400);
                }
            }
        });
    });

    // Chart type switcher buttons (Line vs Bar)
    const chartTypeBtns = document.querySelectorAll('.btn-chart-type');
    chartTypeBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const chartType = this.getAttribute('data-type');
            if (window.stockChart && chartType) {
                // Remove active classes
                chartTypeBtns.forEach(b => {
                    b.classList.remove('active');
                    b.classList.add('btn-outline-primary');
                    b.classList.remove('btn-primary');
                });
                
                // Add active classes to current button
                this.classList.add('active');
                this.classList.remove('btn-outline-primary');
                this.classList.add('btn-primary');
                
                // Change chart type
                const config = window.stockChart.config;
                config.type = chartType;
                
                // Reinstantiate chart
                window.stockChart.destroy();
                const ctx = document.getElementById("stockMovementChart").getContext('2d');
                window.stockChart = new Chart(ctx, config);
            }
        });
    });

    // Floating Action Button (FAB) menu toggle
    const fabMain = document.getElementById('fab-main');
    const fabWrapper = document.getElementById('quick-action-fab');
    if (fabMain && fabWrapper) {
        fabMain.addEventListener('click', function(e) {
            e.stopPropagation();
            fabWrapper.classList.toggle('active');
        });
        
        // Close FAB when clicking anywhere else
        document.addEventListener('click', function(e) {
            if (!fabWrapper.contains(e.target)) {
                fabWrapper.classList.remove('active');
            }
        });
    }

    // Loading State for forms
    const forms = document.querySelectorAll('form:not(#filterForm)');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Memproses...';
            }
        });
    });
    
    // For filter form specifically, trigger thin loading spinner on the submit button without disabling
    const filterForm = document.getElementById('filterForm');
    if (filterForm) {
        filterForm.addEventListener('submit', function() {
            const submitBtn = filterForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Memproses...';
            }
        });
    }
});

/**
 * Universal confirmation alert wrapper utilizing SweetAlert2
 * @param {string} url Target URL to navigate to if confirmed
 * @param {string} title Alert modal title
 * @param {string} text Alert modal description
 */
function confirmDelete(url, title = "Apakah Anda yakin?", text = "Data yang dihapus tidak dapat dikembalikan!") {
    const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
    Swal.fire({
        title: title,
        text: text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#2563EB',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        background: isDark ? '#1e293b' : '#ffffff',
        color: isDark ? '#f8fafc' : '#0f172a',
        backdrop: true
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}

// Toast notification helper
function showToast(message, type = 'success') {
    const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        background: isDark ? '#1e293b' : '#ffffff',
        color: isDark ? '#f8fafc' : '#0f172a',
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });
    Toast.fire({
        icon: type,
        title: message
    });
}
