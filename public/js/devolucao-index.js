document.addEventListener("DOMContentLoaded", function () {

    // DROPDOWN DADOS

    const btnImportar =
        document.getElementById("btnImportar");

    const menuImportar =
        document.getElementById("menuImportar");

    // DROPDOWN RELATÓRIOS

    const btnRelatorios =
        document.getElementById("btnRelatorios");

    const menuRelatorios =
        document.getElementById("menuRelatorios");

    if (btnImportar && menuImportar) {

        btnImportar.addEventListener("click", function (e) {

            e.stopPropagation();

            if (menuRelatorios) {
                menuRelatorios.style.display = "none";
            }

            menuImportar.style.display =
                menuImportar.style.display === "block"
                    ? "none"
                    : "block";

        });

    }

    if (btnRelatorios && menuRelatorios) {

        btnRelatorios.addEventListener("click", function (e) {

            e.stopPropagation();

            if (menuImportar) {
                menuImportar.style.display = "none";
            }

            menuRelatorios.style.display =
                menuRelatorios.style.display === "block"
                    ? "none"
                    : "block";

        });

    }

    document.addEventListener("click", function (e) {

        if (
            menuImportar &&
            btnImportar &&
            !menuImportar.contains(e.target) &&
            !btnImportar.contains(e.target)
        ) {

            menuImportar.style.display = "none";

        }

        if (
            menuRelatorios &&
            btnRelatorios &&
            !menuRelatorios.contains(e.target) &&
            !btnRelatorios.contains(e.target)
        ) {

            menuRelatorios.style.display = "none";

        }

    });

    // INPUT FILE

    const input =
        document.getElementById("inputArquivo");

    const nome =
        document.getElementById("nomeArquivo");

    if (input && nome) {

        input.addEventListener("change", function () {

            if (input.files.length === 0)
                return;

            const file = input.files[0];

            nome.textContent = file.name;

            nome.classList.remove("text-muted");

            nome.classList.add(
                "text-success",
                "fw-bold"
            );

            const confirmar = confirm(
                "Importar este arquivo?\n\n" +
                file.name
            );

            if (confirmar) {

                const form = input.closest("form");

                if (form) {
                    form.submit();
                }

            } else {

                input.value = "";

                nome.innerHTML =
                    "Nenhum arquivo selecionado";

                nome.classList.remove(
                    "text-success",
                    "fw-bold"
                );

                nome.classList.add(
                    "text-muted"
                );

            }

        });

    }

    // DASHBOARD APEXCHARTS

    const data = window.dashboardData;

    if (data && window.ApexCharts) {

        const chartEvolucao = document.querySelector("#chartEvolucao");
        const chartComparacao = document.querySelector("#chartComparacao");
        const chartMotivos = document.querySelector("#chartMotivos");
        const chartMarketplace = document.querySelector("#chartMarketplace");

        if (chartEvolucao) {
            new ApexCharts(chartEvolucao, {
                chart: {
                    type: "area",
                    height: 320,
                    toolbar: { show: false }
                },
                series: [{
                    name: "Devoluções",
                    data: data.dailyData
                }],
                xaxis: {
                    categories: data.dailyLabels
                },
                stroke: {
                    curve: "smooth",
                    width: 3
                },
                colors: ["#0d6efd"],
                dataLabels: {
                    enabled: false
                }
            }).render();
        }

        if (chartComparacao) {
            new ApexCharts(chartComparacao, {
                chart: {
                    type: "bar",
                    height: 320,
                    toolbar: { show: false }
                },
                series: [{
                    name: "Devoluções",
                    data: data.comparacao
                }],
                xaxis: {
                    categories: ["Mês anterior", "Mês atual"]
                },
                colors: ["#6f42c1"]
            }).render();
        }

        if (chartMotivos) {
            new ApexCharts(chartMotivos, {
                chart: {
                    type: "bar",
                    height: 320,
                    toolbar: { show: false }
                },
                series: [{
                    name: "Qtd",
                    data: data.motivosData
                }],
                xaxis: {
                    categories: data.motivosLabels
                },
                colors: ["#dc3545"],
                plotOptions: {
                    bar: {
                        horizontal: true
                    }
                }
            }).render();
        }

        if (chartMarketplace) {
            new ApexCharts(chartMarketplace, {
                chart: {
                    type: "bar",
                    height: 320,
                    toolbar: { show: false }
                },
                series: [{
                    name: "Devoluções",
                    data: data.usuariosData
                }],
                xaxis: {
                    categories: data.usuariosLabels
                },
                colors: ["#198754"],
                plotOptions: {
                    bar: {
                        horizontal: true
                    }
                }
            }).render();
        }

    }

});

// TOGGLE OBS (GLOBAL)

window.toggleObs = function (id) {

    const el =
        document.getElementById("detalhe-" + id);

    if (!el)
        return;

    el.style.display =
        (
            el.style.display === "none" ||
            el.style.display === ""
        )
            ? "table-row"
            : "none";
};

// MENU AÇÕES (GLOBAL)

window.toggleMenu = function (id) {

    event.stopPropagation();

    const menu =
        document.getElementById("menu-" + id);

    if (!menu)
        return;

    document
        .querySelectorAll(".menu-acoes")
        .forEach(x => {

            if (x !== menu) {
                x.style.display = "none";
            }

        });

    menu.style.display =
        menu.style.display === "block"
            ? "none"
            : "block";
};

// FECHAR MENUS AO CLICAR FORA

document.addEventListener("click", function () {

    document
        .querySelectorAll(".menu-acoes")
        .forEach(x => {

            x.style.display = "none";

        });

});
