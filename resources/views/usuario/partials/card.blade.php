<div class="row g-4">

    @forelse($usuarios as $usuario)

        @php

            $partes = explode(' ', trim($usuario->Nome));

            $iniciais = strtoupper(
                substr($partes[0],0,1) .
                (count($partes) > 1
                    ? substr(end($partes),0,1)
                    : '')
            );

            $corPerfil = $usuario->Perfil == 'Administrador'
                ? 'danger'
                : 'primary';

            $corSetor = match($usuario->Setor?->value ?? $usuario->Setor){

                'SAC' => 'warning',

                'OPERACIONAL' => 'success',

                'FISCAL' => 'info',

                'ADMINISTRADOR' => 'danger',

                default => 'secondary'

            };

        @endphp

        <div class="col-xl-4 col-lg-6">

            <div class="card usuario-card h-100 shadow-sm border-0">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div class="d-flex">

                            <div class="usuario-avatar">

                                {{ $iniciais }}

                            </div>

                            <div class="ms-3">

                                <h6 class="mb-1 fw-bold">

                                    {{ $usuario->Nome }}

                                </h6>

                                <small class="text-muted">

                                    {{ $usuario->Email }}

                                </small>

                            </div>

                        </div>

                        <div class="dropdown">

                            <button
                                class="btn btn-link text-secondary p-0"
                                data-bs-toggle="dropdown">

                                <i class="bi bi-three-dots-vertical"></i>

                            </button>

                            <ul class="dropdown-menu dropdown-menu-end">

                                <li>

                                    <a
                                        href="{{ route('usuarios.edit',$usuario->Id) }}"
                                        class="dropdown-item">

                                        <i class="bi bi-pencil me-2"></i>

                                        Editar

                                    </a>

                                </li>

                                <li>

                                    <a
                                        href="{{ route('usuarios.senha',$usuario->Id) }}"
                                        class="dropdown-item">

                                        <i class="bi bi-key me-2"></i>

                                        Alterar Senha

                                    </a>

                                </li>

                                <li>

                                    <a
                                        href="{{ route('usuarios.permissoes.editar',$usuario->Id) }}"
                                        class="dropdown-item">

                                        <i class="bi bi-shield-lock me-2"></i>

                                        Permissões

                                    </a>

                                </li>

                                <li>

                                    <hr class="dropdown-divider">

                                </li>

                                <li>

                                    <form
                                        method="POST"
                                        action="{{ route('usuarios.destroy',$usuario->Id) }}">

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="dropdown-item">

                                            <i class="bi bi-arrow-repeat me-2"></i>

                                            {{ $usuario->Ativo ? 'Desativar' : 'Ativar' }}

                                        </button>

                                    </form>

                                </li>

                            </ul>

                        </div>

                    </div>

                    <div class="mt-4 d-flex flex-wrap gap-2">

                        <span class="badge badge-soft-{{ $corPerfil }}">

                            {{ $usuario->Perfil }}

                        </span>

                        <span class="badge badge-soft-{{ $corSetor }}">

                            {{ $usuario->setor_descricao }}

                        </span>

                        @if($usuario->Ativo)

                            <span class="badge badge-soft-success">

                                Ativo

                            </span>

                        @else

                            <span class="badge badge-soft-secondary">

                                Inativo

                            </span>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    @empty

        <div class="col-12">

            <div class="alert alert-light text-center py-5">

                Nenhum usuário encontrado.

            </div>

        </div>

    @endforelse

</div>

<div class="mt-4">

    {{ $usuarios->links() }}

</div>
