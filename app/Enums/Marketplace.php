<?php

namespace App\Enums;

enum Marketplace: string
{
    case MercadoLivre = 'Mercado Livre';
    case Shopee = 'Shopee';
    case Amazon = 'Amazon';
    case Magalu = 'Magalu';
    case Site = 'Site';
    case Outro = 'Outro';

    /**
     * Nome para exibição.
     */
    public function descricao(): string
    {
        return match ($this) {
            self::MercadoLivre => 'Mercado Livre',
            self::Shopee => 'Shopee',
            self::Amazon => 'Amazon',
            self::Magalu => 'Magalu',
            self::Site => 'Site',
            self::Outro => 'Outro',
        };
    }

    /**
     * Cor Bootstrap.
     */
    public function cor(): string
    {
        return match ($this) {
            self::MercadoLivre => 'warning',
            self::Shopee => 'danger',
            self::Amazon => 'dark',
            self::Magalu => 'primary',
            self::Site => 'success',
            self::Outro => 'secondary',
        };
    }

    /**
     * Ícone Bootstrap.
     */
    public function icone(): string
    {
        return match ($this) {
            self::MercadoLivre => 'bi-shop',
            self::Shopee => 'bi-bag',
            self::Amazon => 'bi-box',
            self::Magalu => 'bi-cart',
            self::Site => 'bi-globe',
            self::Outro => 'bi-box-seam',
        };
    }
}
