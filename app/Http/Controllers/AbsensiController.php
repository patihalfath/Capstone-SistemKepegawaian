<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * AbsensiController — Stub controller untuk fitur export Word absensi.
 * Dibuat agar route '/absensi/export-word' tidak menyebabkan
 * ReflectionException saat route:list / route:cache dijalankan.
 *
 * Implementasi lengkap dapat ditambahkan sesuai kebutuhan.
 */
class AbsensiController extends Controller
{
    /**
     * Export data absensi ke format Word (.docx).
     * TODO: implementasikan sesuai kebutuhan (misal menggunakan PhpWord).
     */
    public function exportWord(Request $request)
    {
        abort(501, 'Fitur export Word belum diimplementasikan.');
    }
}
