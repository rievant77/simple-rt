<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function normalizeCurrency(?string $value): ?int
    {
        if ($value === null) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $value);
        if ($digits === '') {
            return null;
        }

        return (int) $digits;
    }
}
