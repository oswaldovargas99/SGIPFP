import Chart from 'chart.js/auto';

window.initAdminCharts = (
    totalUsuarios,
    totalCoordinadores,
    totalAdministradores,
    totalGeneral
) => {

    // BARRAS
    const barChart = document.getElementById('usuariosChart');

    if (barChart) {

        new Chart(barChart, {
            type: 'bar',

            data: {
                labels: [
                    'Usuarios',
                    'Coordinadores',
                    'Administradores'
                ],

                datasets: [{
                    label: 'Total',

                    data: [
                        totalUsuarios,
                        totalCoordinadores,
                        totalAdministradores
                    ],

                    backgroundColor: [
                        '#1e3a8a',
                        '#4338ca',
                        '#047857'
                    ],

                    borderRadius: 6
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    // DOUGHNUT
    const doughnutChart = document.getElementById('rolesDoughnutChart');

    if (doughnutChart) {

        new Chart(doughnutChart, {
            type: 'doughnut',

            data: {
                labels: [
                    'Usuarios',
                    'Coordinadores',
                    'Administradores'
                ],

                datasets: [{
                    data: [
                        totalUsuarios,
                        totalCoordinadores,
                        totalAdministradores
                    ],

                    backgroundColor: [
                        '#1e3a8a',
                        '#4338ca',
                        '#047857'
                    ]
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }

    // LINE
    const lineChart = document.getElementById('tendenciaChart');

    if (lineChart) {

        new Chart(lineChart, {
            type: 'line',

            data: {
                labels: [
                    'Usuarios',
                    'Coordinadores',
                    'Administradores',
                    'Total General'
                ],

                datasets: [{
                    label: 'Registros',

                    data: [
                        totalUsuarios,
                        totalCoordinadores,
                        totalAdministradores,
                        totalGeneral
                    ],

                    borderColor: '#1e3a8a',
                    backgroundColor: 'rgba(30,58,138,0.1)',

                    fill: true,
                    tension: 0.4
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

};