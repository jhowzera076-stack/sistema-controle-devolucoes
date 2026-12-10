document.addEventListener('DOMContentLoaded', function () {

    if (typeof evolucaoDiaria === 'undefined') {
        return;
    }

    const options = {

        chart: {

            type: 'area',

            height: 350,

            toolbar: {

                show: false

            }

        },

        dataLabels: {

            enabled: false

        },

        stroke: {

            curve: 'smooth',

            width: 3

        },

        fill: {

            opacity: 0.25

        },

        series: [

            {

                name: 'Devoluções',

                data: evolucaoDiaria.map(item => item.total)

            }

        ],

        xaxis: {

            categories: evolucaoDiaria.map(item => item.data)

        },

        tooltip: {

            theme: 'light'

        }

    };

    new ApexCharts(

        document.querySelector("#graficoEvolucao"),

        options

    ).render();

if (typeof comparacaoMensal !== 'undefined') {

    const optionsComparacao = {

        chart: {

            type: 'donut',

            height: 320

        },

        labels: [

            'Mês Atual',

            'Mês Anterior'

        ],

        series: [

            comparacaoMensal.atual,

            comparacaoMensal.anterior

        ],

        legend: {

            position: 'bottom'

        },

        dataLabels: {

            enabled: true

        },

        stroke: {

            width: 0

        }

    };

    new ApexCharts(

        document.querySelector("#graficoComparacao"),

        optionsComparacao

    ).render();

}

});
