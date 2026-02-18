<?php

namespace App\Support;

final class Money
{
    public static function formatUsd(int $cents): string
    {
        $amount = number_format($cents / 100, 2, '.', ',');

        return '$'.$amount;
    }
}

