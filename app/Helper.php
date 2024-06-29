<?php

use App\Mail\EmailSend;
use App\Mail\SendBackLabourMail;
use App\Models\Admin;
use App\Models\Profile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use PhpParser\Node\Expr\FuncCall;

if (! function_exists('en2mm')) {
    function en2mm($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $my, (string) $content);
    }
}

if (! function_exists('formatPeriodMM')) {
    function formatPeriodMM($year = 0, $month = 0, $day = 0)
    {
        $units = ['နှစ်', 'လ', 'ရက်'];

        return collect([$year, $month, $day])->map(fn ($c, $i) => ($c ? en2mm($c).' '.$units[$i] : ''))->join(' ');
    }
}

if (! function_exists('formatPeriodEN')) {
    function formatPeriodEN($year = 0, $month = 0, $day = 0)
    {
        $units = ['year', 'month', 'day'];

        return collect([$year, $month, $day])->map(fn ($c, $i) => ($c ? $c.' '.\Illuminate\Support\Str::plural($units[$i], $c) : ''))->join(' ');
    }
}

if (! function_exists('formatDateMM')) {
    function formatDateMM($date)
    {
        return en2mm(formatDateEN($date));
    }
}

if (! function_exists('formatDateEN')) {
    function formatDateEN($date)
    {
        return Carbon::parse($date)->format('d - m - Y');
    }
}

if (! function_exists('css')) {
    function css($arr)
    {
        return Arr::toCssClasses($arr);
    }
}

if (! function_exists('num_to_word')) {
    function num_to_word($i)
    {
        return app('number.formatter')->format($i);
    }
}

if (! function_exists('num_to_word_mm')) {
    function num_to_word_mm($i)
    {
        return app('number.formatter_mm')->format($i);
    }
}

if (! function_exists('user')) {
    function user(): User
    {
        return auth()->user();
    }
}

if (! function_exists('admin')) {
    function admin(): Admin
    {
        return auth('admin')->user();
    }
}

if (! function_exists('profile')) {
    function profile(): Profile
    {
        return user()->profile()->firstOrCreate([], ['status' => 0]);
    }
}

if (! function_exists('unit')) {
    function unit($v, $u = ' $')
    {
        return $v == null ? '-' : "{$v} {$u}";
    }
}

if (! function_exists('getcsv')) {
    function getcsv($f)
    {
        $csv = file($f);
        $arr = [];
        foreach ($csv as $line) {
            $arr[] = str_getcsv($line);
        }

        return $arr;
    }
}

if(! function_exists('formatMonth')) {
    function formatMonth($date) {
        $months = ['01','02','03','04','05','06','07','08','09','10','11','12'];
        $f_months = ["ဇန်နဝါရီလ","ဖေဖော်ဝါရီလ","မတ်လ","ဧပြီလ","မေလ","ဇွန်လ","ဇူလိုင်လ","ဩဂုတ်လ","စက်တင်ဘာလ","အောက်တိုဘာလ","နိုဝင်ဘာလ","ဒီဇင်ဘာလ"];
        return str_replace($months, $f_months, (string) $date);
    }
}

if (! function_exists('fileValidate')) {
    function fileValidate($attachment, $o_key) {
        if (count($o_key) != 0) {
            $files = collect($attachment)->except($o_key)->all();
            if (count($files) != 0) {
                file_validator($files);
            }

            foreach ($o_key as $key) {
                $other_attachments = collect($attachment)->only($key)->all();
                foreach ($other_attachments as $file) {
                    file_validator($file);
                }
            }
        } else {
            file_validator($attachment);
        }
    }

    function file_validator($file){
        Validator::make($file, [
            '*' => "file|mimes:png,jpg,pdf,jpeg|max:15360",
        ])->validate();
    }
}

if (! function_exists('dmy')) {
    function dmy($date){
        return Carbon::parse($date)->format('d/m/y');
    }
}

if (!function_exists('email_send')) {
    function email_send($user_id, $message) {
        $user = User::find($user_id);
        $user ? Mail::to($user->email)->send(new EmailSend($user, $message)) : '';
    }
}
