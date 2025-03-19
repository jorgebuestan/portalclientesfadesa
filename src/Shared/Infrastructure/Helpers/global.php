<?php

use Carbon\Carbon;
use Illuminate\Support\Number;
use Illuminate\Support\Facades\Auth;

if (!function_exists('toArray')) {
    function toArray($data, $asociative = false)
    {
        return json_decode(json_encode($data), $asociative);
    }
}
if (!function_exists('slugify')) {
    /**
     * Genera un slug a partir de un nombre de archivo manteniendo la extensión
     *
     * @param string $nombre Nombre del archivo
     * @return string Slug generado
     */
    function slugify(string $nombre): string
    {
        $slug = str_replace(' ', '-', trim($nombre));
        $slug = str_replace('__', '-', $slug);
        $slug = preg_replace('/[^a-z0-9-_.]/i', '', $slug);
        $slug = trim($slug, '-');
        return $slug;
    }
}
if (!function_exists('can')) {
    function can($permission)
    {
        return Auth::user()->can($permission);
    }
}
if (!function_exists('starMonth')) {
    function starMonth($format = 'Y-m-d')
    {
        $s = Carbon::now()->startOfMonth()->startOfDay();

        return $s->format($format);
    }
}
if (!function_exists('endOfMonth')) {
    function endOfMonth($format = 'Y-m-d')
    {
        $s = Carbon::now()->endOfMonth()->endOfDay();

        return $s->format($format);
    }
}
if (!function_exists('removeSpaces')) {
    function removeSpaces($string)
    {
        return preg_replace("/\s+/", " ", trim($string));
    }
}
if (!function_exists('dateFormat')) {
    function dateFormat(string|Datetime $date, $format = 'Y-m-d')
    {
        $s = Carbon::parse($date);
        return $s->format($format);
    }
}
if (!function_exists('centToDec')) {
    function centToDec(float|int|string $value)
    {
        if (!is_numeric($value) || $value == 0)  return 0;
        return (float) Number::format(($value / 100), 2);
    }
}
if (!function_exists('decToCent')) {
    function decToCent(float|int|string $value)
    {
        if (!is_float($value) || $value == 0)  return 0;
        return (int) ($value * 100);
    }
}
