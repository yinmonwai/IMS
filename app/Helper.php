<?php

use Carbon\Carbon;
use Illuminate\Support\Arr;

function en2mm($content)
{
    $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

    return str_replace($en, $my, (string) $content);
}

function formatPeriodMM($year = 0, $month = 0, $day = 0)
{
    $units = ['နှစ်', 'လ', 'ရက်'];

    return collect([$year, $month, $day])->map(fn ($c, $i) => ($c ? en2mm($c).' '.$units[$i] : ''))->join(' ');
}

function formatPeriodEN($year = 0, $month = 0, $day = 0)
{
    $units = ['year', 'month', 'day'];

    return collect([$year, $month, $day])->map(fn ($c, $i) => ($c ? $c.' '.\Illuminate\Support\Str::plural($units[$i], $c) : ''))->join(' ');
}

function formatDateMM($date)
{
    return en2mm(formatDateEN($date));
}

function formatDateEN($date)
{
    return Carbon::parse($date)->format('d - m - Y');
}

function css($arr)
{
    return Arr::toCssClasses($arr);
}

function num_to_word($i)
{
    return app('number.formatter')->format($i);
}
