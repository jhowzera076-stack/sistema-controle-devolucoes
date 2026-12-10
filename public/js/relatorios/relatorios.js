document.addEventListener('DOMContentLoaded', function () {
const charts = {};

    if (document.querySelector('#graficoEvolucao')) {

        const optionsEvolucao = {

            chart: {
                type: 'area',
                height: 350,
                toolbar: {
                    show: false
                },
                zoom: {
                    enabled: false
                }
            },

            series: [
                {
                    name: 'Devoluções',
                    data: evolucaoDiaria
                }
            ],

            xaxis: {
                categories: categoriasEvolucao,
                labels: {
                    rotate: -45
                }
            },

            yaxis: {
                forceNiceScale: true
            },

            stroke: {
                curve: 'smooth',
                width: 3
            },

            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.45,
                    opacityTo: 0.08
                }
            },

            dataLabels: {
                enabled: false
            },

            markers: {
                size: 4,
                hover: {
                    size: 7
                }
            },

            grid: {
                borderColor: '#ececec',
                strokeDashArray: 4
            },

            tooltip: {
                theme: 'light'
            }

        };

        window.chartEvolucao = new ApexCharts(
            document.querySelector('#graficoEvolucao'),
            optionsEvolucao
        );

        window.chartEvolucao.render();
        charts.evolucao = window.chartEvolucao;

    }

if (document.querySelector('#graficoStatus')) {

    const optionsStatus = {

        chart: {
            type: 'donut',
            height: 350
        },

        labels: statusLabels,

        series: statusSeries,

        legend: {
            position: 'bottom',
            fontSize: '14px'
        },

        dataLabels: {
            enabled: true
        },

        plotOptions: {
            pie: {
                donut: {
                    size: '68%'
                }
            }
        },

        stroke: {
            width: 0
        },

        tooltip: {
            theme: 'light'
        },

        responsive: [
            {
                breakpoint: 768,
                options: {
                    chart: {
                        height: 300
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        ]

    };

    window.chartStatus = new ApexCharts(
        document.querySelector('#graficoStatus'),
        optionsStatus
    );

    window.chartStatus.render();
    charts.status = window.chartStatus;

}

if (document.querySelector('#graficoMarketplace')) {

    const optionsMarketplace = {

        chart: {
            type: 'bar',
            height: 350,
            toolbar: {
                show: false
            }
        },

        series: [
            {
                name: 'Devoluções',
                data: seriesMarketplace
            }
        ],

        xaxis: {
            categories: categoriasMarketplace
        },

        plotOptions: {
            bar: {
                borderRadius: 6,
                distributed: true,
                columnWidth: '55%'
            }
        },

        dataLabels: {
            enabled: false
        },

        legend: {
            show: false
        },

        grid: {
            borderColor: '#ececec',
            strokeDashArray: 4
        },

        tooltip: {
            theme: 'light'
        },

        responsive: [
            {
                breakpoint: 768,
                options: {
                    chart: {
                        height: 300
                    }
                }
            }
        ]

    };

    window.chartMarketplace = new ApexCharts(
        document.querySelector('#graficoMarketplace'),
        optionsMarketplace
    );

    window.chartMarketplace.render();
    charts.marketplace = window.chartMarketplace;

}

    if (document.querySelector('#graficoMotivos')) {

        const optionsMotivos = {

            chart: {

                type: 'bar',

                height: 350,

                toolbar: {

                    show: false

                }

            },

            series: [

                {

                    name: 'Quantidade',

                    data: seriesMotivos

                }

            ],

            xaxis: {

                categories: categoriasMotivos

            },

            plotOptions: {

                bar: {

                    horizontal: true,

                    borderRadius: 6,

                    barHeight: '60%'

                }

            },

            dataLabels: {

                enabled: true

            },

            grid: {

                borderColor: '#ececec',

                strokeDashArray: 4

            },

            tooltip: {

                theme: 'light'

            },

            responsive: [

                {

                    breakpoint: 768,

                    options: {

                        chart: {

                            height: 320

                        }

                    }

                }

            ]

        };

window.chartMotivos = new ApexCharts(
    document.querySelector('#graficoMotivos'),
    optionsMotivos
);

window.chartMotivos.render();
charts.motivos = window.chartMotivos;

    }

if (document.querySelector('#graficoFluxo')) {

    const optionsFluxo = {

        chart: {
            type: 'line',
            height: 350,
            toolbar: {
                show: false
            }
        },

        series: [
    {
        name: 'Quantidade',
        data: seriesFluxo
    }
],

        xaxis: {
            categories: categoriasFluxo
        },

        stroke: {
            width: 3,
            curve: 'smooth'
        },

        markers: {
            size: 4
        },

        dataLabels: {
            enabled: false
        },

        grid: {
            borderColor: '#ececec',
            strokeDashArray: 4
        },

        tooltip: {
            theme: 'light'
        },

        legend: {
            position: 'top'
        },

        responsive: [
            {
                breakpoint: 768,
                options: {
                    chart: {
                        height: 300
                    }
                }
            }
        ]

    };

    window.chartFluxo = new ApexCharts(
        document.querySelector('#graficoFluxo'),
        optionsFluxo
    );

    window.chartFluxo.render();
    charts.fluxo = window.chartFluxo;

}

if (document.querySelector('#graficoTempo')) {

    const optionsTempo = {

        chart: {
            type: 'bar',
            height: 350,
            toolbar: {
                show: false
            }
        },

        series: [
            {
                name: 'Dias',
                data: seriesTempo
            }
        ],

        xaxis: {
            categories: categoriasTempo
        },

        plotOptions: {
            bar: {
                borderRadius: 6,
                columnWidth: '45%'
            }
        },

        dataLabels: {
            enabled: true,
            formatter: function (val) {
                return `${val} dias`;
            }
        },

        yaxis: {
            title: {
                text: 'Dias'
            }
        },

        grid: {
            borderColor: '#ececec',
            strokeDashArray: 4
        },

        tooltip: {
            theme: 'light',
            y: {
                formatter: function (val) {
                    return `${val} dias`;
                }
            }
        },

        responsive: [
            {
                breakpoint: 768,
                options: {
                    chart: {
                        height: 300
                    }
                }
            }
        ]

    };

    window.chartTempo = new ApexCharts(
        document.querySelector('#graficoTempo'),
        optionsTempo
    );

    window.chartTempo.render();
    charts.tempo = window.chartTempo;

}

window.obterGraficosBase64 = async function () {

    const imagens = {};

    for (const [nome, chart] of Object.entries(charts)) {

        if (!chart) {
            continue;
        }

        try {

            const data = await chart.dataURI();

            imagens[nome] = data.imgURI;

        } catch (e) {

            console.error(`Erro ao exportar gráfico ${nome}`, e);

        }

    }

    return imagens;

};

});
