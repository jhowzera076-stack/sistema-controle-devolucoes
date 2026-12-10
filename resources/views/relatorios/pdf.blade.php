<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <title>Relatório de Devoluções</title>

    <style>

        *{
            box-sizing:border-box;
        }

        body{
            font-family: DejaVu Sans,sans-serif;
            font-size:11px;
            color:#222;
        }

        h1{
            margin:0;
            font-size:22px;
        }

        h2{
            margin:30px 0 10px;
            font-size:16px;
            border-bottom:1px solid #ddd;
            padding-bottom:5px;
        }

        p{
            margin:4px 0;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#0d6efd;
            color:#fff;
            padding:8px;
            border:1px solid #ddd;
            font-size:11px;
        }

        td{
            padding:7px;
            border:1px solid #ddd;
            font-size:10px;
        }

        .header{
            margin-bottom:20px;
        }

        .cards{
            width:100%;
            margin:20px 0;
        }

        .card{
            width:24%;
            display:inline-block;
            vertical-align:top;
            border:1px solid #ccc;
            border-radius:4px;
            padding:12px;
            margin-right:1%;
        }

        .card:last-child{
            margin-right:0;
        }

        .titulo-card{
            color:#666;
            font-size:10px;
        }

        .valor-card{
            font-size:24px;
            font-weight:bold;
            margin-top:6px;
        }

        .resumo{
            border:1px solid #ddd;
            background:#f8f9fa;
            padding:12px;
            margin:20px 0;
        }

        .grafico{
            border:1px solid #ddd;
            padding:15px;
            margin-top:20px;
            text-align:center;
            color:#777;
        }

        .rodape{
            margin-top:30px;
            text-align:right;
            font-size:10px;
            color:#777;
        }

        .text-center{
            text-align:center;
        }

    </style>

</head>

<body>

<div class="header">

    <h1>Relatório de Devoluções</h1>

    <p>

        <strong>Emitido em:</strong>

        {{ now()->format('d/m/Y H:i') }}

    </p>

    <p>

        <strong>Período:</strong>

        {{ $periodo['inicio'] ?? '--' }}

        até

        {{ $periodo['fim'] ?? '--' }}

    </p>

</div>

<div class="cards">

    <div class="card">

        <div class="titulo-card">Total</div>

        <div class="valor-card">

            {{ $cards['total'] ?? 0 }}

        </div>

    </div>

    <div class="card">

        <div class="titulo-card">Pendentes</div>

        <div class="valor-card">

            {{ $cards['pendentes'] ?? 0 }}

        </div>

    </div>

    <div class="card">

        <div class="titulo-card">Recebidas</div>

        <div class="valor-card">

            {{ $cards['recebidas'] ?? 0 }}

        </div>

    </div>

    <div class="card">

        <div class="titulo-card">Concluídas</div>

        <div class="valor-card">

            {{ $cards['concluidas'] ?? 0 }}

        </div>

    </div>

</div>

<h2>Devoluções</h2>

<table>

    <thead>

        <tr>

            <th>Data</th>

            <th>Cliente</th>

            <th>Pedido</th>

            <th>Marketplace</th>

            <th>Status</th>

        </tr>

    </thead>

    <tbody>

    @forelse($devolucoes as $d)

        <tr>

            <td>{{ $d->DataRegistro?->format('d/m/Y') }}</td>

            <td>{{ $d->Nome }}</td>

            <td>{{ $d->Pedido }}</td>

            <td>{{ $d->Marketplace }}</td>

            <td>{{ $d->status_descricao }}</td>

        </tr>

    @empty

        <tr>

            <td colspan="5" class="text-center">

                Nenhuma devolução encontrada.

            </td>

        </tr>

    @endforelse

    </tbody>

</table>

<h2>Gráficos</h2>

@if(!empty($graficosPdf))

    @foreach($graficosPdf as $titulo => $imagem)

        <div style="margin-bottom:25px; page-break-inside:avoid;">

            <h3 style="font-size:14px; margin-bottom:10px; text-transform:capitalize;">

                {{ str_replace('_', ' ', $titulo) }}

            </h3>

            <img
                src="{{ $imagem }}"
                style="width:100%; border:1px solid #ddd;">

        </div>

    @endforeach

@else

    <div class="grafico">

        Nenhum gráfico foi enviado para o relatório.

    </div>

@endif
