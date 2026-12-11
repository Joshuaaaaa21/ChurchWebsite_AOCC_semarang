<?php

namespace App\Http\Controllers\Admin\Concerns;

use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use Throwable;

trait HandlesAdminCrudErrors
{
    /**
     * Execute an admin write/upload/delete action and convert storage or schema exceptions into user-friendly flash errors.
     *
     * @param  Closure(): RedirectResponse  $callback
     */
    protected function runSafeAdminAction(Closure $callback): RedirectResponse
    {
        try {
            return $callback();
        } catch (InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        } catch (QueryException $e) {
            Log::error('Admin database error during save/delete.', [
                'controller' => static::class,
                'message' => $e->getMessage(),
            ]);

            $raw = strtolower($e->getMessage());

            if (str_contains($raw, 'no such column') || str_contains($raw, 'unknown column')) {
                return back()
                    ->withInput()
                    ->with('error', 'Struktur database di server belum diperbarui (kolom galeri/foto baru belum ada). Silakan buka menu Dashboard Admin lalu klik tombol "Sinkronkan Database Sekarang".');
            }

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan perubahan ke database. Pastikan file database dapat ditulis di server.');
        } catch (Throwable $e) {
            Log::error('Unexpected admin action error.', [
                'controller' => static::class,
                'exception' => $e::class,
                'message' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kendala saat memproses permintaan ('.$e->getMessage().').');
        }
    }
}
