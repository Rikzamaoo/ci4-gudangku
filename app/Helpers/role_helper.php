<?php
if (! function_exists('is_admin')) {
    function is_admin(): bool
    {
        return session()->get('role') === 'admin';
    }
}
if (! function_exists('is_petugas')) {
    function is_petugas(): bool
    {
        return session()->get('role') === 'petugas';
    }
}