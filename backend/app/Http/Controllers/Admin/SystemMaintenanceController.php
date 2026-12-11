<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\HomePageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class SystemMaintenanceController extends Controller
{
    public function migrate(): RedirectResponse
    {
        try {
            Artisan::call('migrate', ['--force' => true]);

            $disk = Storage::disk('public');

            if (! $disk->exists('uploads')) {
                $disk->makeDirectory('uploads');
            }

            HomePageService::clearCache();

            return redirect()
                ->route('admin.dashboard')
                ->with('status', 'Sinkronisasi database (migrasi) & folder upload berhasil dijalankan.');
        } catch (Throwable $e) {
            Log::error('Admin triggered migration failed.', [
                'exception' => $e::class,
                'message' => $e->getMessage(),
            ]);

            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Gagal menjalankan migrasi database: '.$e->getMessage());
        }
    }
}
