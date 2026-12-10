<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

final class SkuExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('sku_badge', [$this, 'skuBadge'], ['is_safe' => ['html']]),
        ];
    }

    public function skuBadge(string $sku): string
    {
        return '<span class="badge">'.htmlspecialchars($sku).'</span>';
    }
}