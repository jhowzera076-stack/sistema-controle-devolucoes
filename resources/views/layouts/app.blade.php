<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>

        @yield('title', 'Controle de Devoluções')

    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <link rel="stylesheet" href="{{ asset('css/devolucao-index.css') }}">

    <link rel="stylesheet" href="{{ asset('css/usuario-index.css') }}">

    @stack('styles')

</head>

<body>

    @include('partials.sidebar')

    <main class="content">

        {{-- Topbar --}}
        @include('partials.topbar')

        <div class="container-fluid mt-3">

            @if(session('success'))

                <div class="alert alert-success alert-dismissible fade show shadow-sm">

                    <i class="bi bi-check-circle-fill me-2"></i>

                    {{ session('success') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>

                </div>

            @endif

            @if(session('error'))

                <div class="alert alert-danger alert-dismissible fade show shadow-sm">

                    <i class="bi bi-x-circle-fill me-2"></i>

                    {{ session('error') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>

                </div>

            @endif

            @if(session('warning'))

                <div class="alert alert-warning alert-dismissible fade show shadow-sm">

                    <i class="bi bi-exclamation-triangle-fill me-2"></i>

                    {{ session('warning') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>

                </div>

            @endif

            @if(session('info'))

                <div class="alert alert-info alert-dismissible fade show shadow-sm">

                    <i class="bi bi-info-circle-fill me-2"></i>

                    {{ session('info') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>

                </div>

            @endif

        </div>

        {{-- Conteúdo da Página --}}
        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/site.js') }}"></script>

    <script src="{{ asset('js/validation.js') }}"></script>

    <script src="{{ asset('js/masks.js') }}"></script>

    <script src="{{ asset('js/devolucao/anexos.js') }}"></script>

    <script src="{{ asset('js/devolucao/visualizar.js') }}"></script>

    @stack('scripts')

</body>

</html>
