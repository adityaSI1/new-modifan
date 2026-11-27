document.addEventListener('DOMContentLoaded', function() {
    // Sidebar Toggle
    const sidebarToggler = document.getElementById('sidebarToggler');
    const adminSidebar = document.getElementById('adminSidebar');
    
    if (sidebarToggler && adminSidebar) {
        sidebarToggler.addEventListener('click', function() {
            adminSidebar.classList.toggle('show');
        });
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        if (window.innerWidth < 768) {
            const isClickInsideSidebar = adminSidebar.contains(event.target);
            const isClickOnToggler = sidebarToggler.contains(event.target);
            
            if (!isClickInsideSidebar && !isClickOnToggler && adminSidebar.classList.contains('show')) {
                adminSidebar.classList.remove('show');
            }
        }
    });
    
    // Initialize Charts if Chart.js is loaded
    if (typeof Chart !== 'undefined') {
        initCharts();
    }
});

function initCharts() {
    // Common Chart Options
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = "#5B6573";
    
    // 1. Member Growth Chart (Line/Area)
    const ctxMember = document.getElementById('memberGrowthChart');
    if (ctxMember) {
        new Chart(ctxMember, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Total Members',
                    data: [1200, 1350, 1500, 1680, 1850, 2050, 2200, 2350, 2500, 2650, 2750, 2847],
                    borderColor: '#1565C0',
                    backgroundColor: 'rgba(21, 101, 192, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#FFFFFF',
                    pointBorderColor: '#1565C0',
                    pointBorderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1F2937',
                        padding: 10,
                        titleFont: { size: 13 },
                        bodyFont: { size: 13 },
                        displayColors: false
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 } }
                    },
                    y: {
                        grid: {
                            color: '#E5E7EB',
                            drawBorder: false
                        },
                        ticks: { font: { size: 11 } },
                        beginAtZero: true
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
            }
        });
    }

    // 2. Content Activity Chart (Bar)
    const ctxContent = document.getElementById('contentActivityChart');
    if (ctxContent) {
        new Chart(ctxContent, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        label: 'Pages',
                        data: [5, 3, 4, 6, 2, 7, 5, 4, 3, 5, 4, 2],
                        backgroundColor: '#1565C0',
                        borderRadius: 4
                    },
                    {
                        label: 'News',
                        data: [2, 4, 3, 5, 4, 3, 6, 2, 4, 3, 5, 4],
                        backgroundColor: '#0B3A82',
                        borderRadius: 4
                    },
                    {
                        label: 'Events',
                        data: [1, 0, 2, 1, 3, 1, 0, 2, 1, 0, 2, 1],
                        backgroundColor: '#4ade80',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 8,
                            font: { size: 11 }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1F2937',
                        padding: 10,
                        titleFont: { size: 13 },
                        bodyFont: { size: 13 }
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        grid: { display: false },
                        ticks: { font: { size: 11 } }
                    },
                    y: {
                        stacked: true,
                        grid: {
                            color: '#E5E7EB',
                            drawBorder: false
                        },
                        ticks: { font: { size: 11 }, stepSize: 5 },
                        beginAtZero: true
                    }
                }
            }
        });
    }
}
