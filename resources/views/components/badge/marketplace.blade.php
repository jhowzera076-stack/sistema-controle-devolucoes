@props([
    'marketplace'
])

<span class="badge bg-secondary">
    <i class="bi bi-shop me-1"></i>
    {{ $marketplace ?? 'Não informado' }}
</span>
