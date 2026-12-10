<div class="card shadow-sm border-0">

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>

                    <th width="70"></th>

                    <th>Usuário</th>

                    <th>Perfil</th>

                    <th>Setor</th>

                    <th>Status</th>

                    <th width="90" class="text-center">

                        Ações

                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($usuarios as $usuario)

                    <tr>

                        {{-- Avatar --}}
                        <td>

                            @php

                                $partes = explode(' ', trim($usuario->Nome));

                                $iniciais = strtoupper(
                                    substr($partes[0],0,1) .
                                    (count($partes) > 1
                                        ? substr(end($partes),0,1)
                                        : '')
                                );

                            @endphp

                            <div
                                class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm"
                                style="width:46px;height:46px;font-weight:700;font-size:15px;">

                                {{ $iniciais }}

                            </div>

                        </td>

                        {{-- Nome + Email --}}
                        <td>

                            <div class="fw-semibold">

                                {{ $usuario->Nome }}

                            </div>

                            <small class="text-muted">

                                {{ $usuario->Email }}

                            </small>

                        </td>

                        {{-- Perfil --}}
<td>

    @if($usuario->Perfil == 'Administrador')

        <span class="badge badge-soft-danger">

            Administrador

        </span>

    @else

        <span class="badge badge-soft-primary">

            Usuário

        </span>

    @endif

</td>

                        {{-- Setor --}}
                        <td>

                            @php

                                $corSetor = match($usuario->Setor?->value ?? $usuario->Setor){

                                    'SAC' => 'warning',

                                    'OPERACIONAL' => 'success',

                                    'FISCAL' => 'info',

                                    'ADMINISTRADOR' => 'danger',

                                    default => 'secondary'

                                };

                            @endphp

                            <span class="badge badge-soft-{{ $corSetor }}">

                                {{ $usuario->setor_descricao }}

                            </span>

                        </td>

                        {{-- Status --}}
                        <td>

                            @if($usuario->Ativo)

    <span class="badge badge-soft-success">

        Ativo

    </span>

@else

    <span class="badge badge-soft-secondary">

        Inativo

    </span>

@endif

                        </td>

                        {{-- Ações --}}
                        <td class="text-center">

                            <div class="dropdown">

                                <button
                                    class="btn btn-sm btn-outline-secondary"
                                    data-bs-toggle="dropdown">

                                    <i class="bi bi-three-dots-vertical"></i>

                                </button>

                                <ul class="dropdown-menu dropdown-menu-end">

                                    <li>

                                        <a
                                            href="{{ route('usuarios.edit', $usuario->Id) }}"
                                            class="dropdown-item">

                                            <i class="bi bi-pencil-square me-2"></i>

                                            Editar

                                        </a>

                                    </li>

                                    <li>

                                        <a
                                            href="{{ route('usuarios.senha', $usuario->Id) }}"
                                            class="dropdown-item">

                                            <i class="bi bi-key me-2"></i>

                                            Alterar Senha

                                        </a>

                                    </li>

                                    <li>

                                        <a
                                            href="{{ route('usuarios.permissoes.editar', $usuario->Id) }}"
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
                                            action="{{ route('usuarios.destroy', $usuario->Id) }}">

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

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="6"
                            class="text-center text-muted py-5">

                            Nenhum usuário encontrado.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="card-footer bg-white">

        {{ $usuarios->links() }}

    </div>

</div>
