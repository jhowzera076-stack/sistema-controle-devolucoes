async function exportarRelatorio(tipo) {

    try {

        const graficos = {};

        await capturarGrafico(window.chartStatus, 'status', graficos);
        await capturarGrafico(window.chartMarketplace, 'marketplace', graficos);
        await capturarGrafico(window.chartMotivos, 'motivos', graficos);
        await capturarGrafico(window.chartFluxo, 'fluxo', graficos);
        await capturarGrafico(window.chartTempo, 'tempo', graficos);

        const form = new FormData();

        form.append('_token', document.querySelector('meta[name="csrf-token"]').content);

        form.append('tipo', tipo);

        Object.keys(graficos).forEach(nome => {
            form.append(nome, graficos[nome]);
        });

        const response = await fetch('/relatorios/exportar', {
            method: 'POST',
            body: form
        });

        if (!response.ok) {
            throw new Error('Erro ao exportar relatório.');
        }

        const blob = await response.blob();

        const url = window.URL.createObjectURL(blob);

        const a = document.createElement('a');

        a.href = url;

        a.download = tipo === 'pdf'
            ? 'Relatorio.pdf'
            : 'Relatorio.xlsx';

        document.body.appendChild(a);

        a.click();

        a.remove();

        window.URL.revokeObjectURL(url);

    } catch (e) {

        console.error(e);

        alert('Não foi possível gerar o relatório.');

    }

}

/**
 * Captura um gráfico ApexCharts como PNG
 */
async function capturarGrafico(chart, nome, graficos) {

    if (!chart) {
        return;
    }

    const data = await chart.dataURI();

    const blob = await (await fetch(data.imgURI)).blob();

    graficos[nome] = blob;

}
