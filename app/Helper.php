<?php

function en2mm($content)
{
    $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

    return str_replace($en, $my, (string) $content);
}

function formatPeriod($year, $month, $day)
{
    $units = ['နှစ်', 'လ', 'ရက်'];
    return collect([$year, $month, $day])->map(fn ($c, $i) => ($c ? en2mm($c) . ' ' . $units[$i] : ''))->join(' ');
}
