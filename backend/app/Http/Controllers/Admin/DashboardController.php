<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactPerson;
use App\Models\Event;
use App\Models\GrowthGroup;
use App\Models\MemberRegistration;
use App\Models\Pastor;
use App\Models\Sermon;
use App\Models\SiteContent;
use App\Models\SocialLink;
use App\Models\WorshipCategory;
use App\Services\MemberRegistrationService;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(MemberRegistrationService $registrationService): View
    {
        $stats = [
            'unread_registrations' => MemberRegistration::query()->where('status', RegistrationStatus::Unread)->count(),
            'total_registrations' => MemberRegistration::query()->count(),
            'sermons' => Sermon::query()->count(),
            'events' => Event::query()->count(),
            'pastors' => Pastor::query()->count(),
            'worship_categories' => WorshipCategory::query()->count(),
            'growth_groups' => GrowthGroup::query()->count(),
            'contacts' => ContactPerson::query()->count(),
            'social_links' => SocialLink::query()->count(),
            'site_contents' => SiteContent::query()->count(),
        ];

        $recentRegistrations = MemberRegistration::query()
            ->latest()
            ->limit(6)
            ->get();

        $driver = (string) config('database.default', 'sqlite');
        $dbConfig = (array) config('database.connections.'.$driver, []);
        $dbTarget = $driver === 'sqlite'
            ? (string) ($dbConfig['database'] ?? database_path('database.sqlite'))
            : trim(((string) ($dbConfig['database'] ?? '')).' @ '.((string) ($dbConfig['host'] ?? '127.0.0.1')));

        $requiredColumns = [
            ['pastors', 'gallery_photos'],
            ['pastors', 'use_photo'],
            ['worship_categories', 'gallery_images'],
            ['worship_categories', 'whatsapp_number'],
            ['growth_groups', 'gallery_images'],
            ['growth_groups', 'whatsapp_number'],
            ['events', 'gallery_images'],
            ['sermons', 'views_count'],
            ['sermons', 'likes_count'],
        ];

        $missingColumns = [];

        foreach ($requiredColumns as [$table, $column]) {
            if (! Schema::hasColumn($table, $column)) {
                $missingColumns[] = "{$table}.{$column}";
            }
        }

        $publicStorageDir = storage_path('app/public');
        $uploadsDir = storage_path('app/public/uploads');

        if (! is_dir($uploadsDir) && is_writable($publicStorageDir)) {
            @mkdir($uploadsDir, 0755, true);
        }

        $mailDriver = (string) config('mail.default', 'log');
        $smtpPasswordSet = trim((string) config('mail.mailers.smtp.password', '')) !== '';
        $mailReady = ($mailDriver === 'smtp' && $smtpPasswordSet) || $mailDriver === 'sendmail';
        $registrationEmailEnabled = (bool) config('mail.registration_email_enabled', false);

        $systemHealth = [
            'db_driver' => strtoupper($driver),
            'db_target' => $dbTarget,
            'missing_columns' => $missingColumns,
            'needs_migration' => $missingColumns !== [],
            'uploads_writable' => is_dir($uploadsDir) ? is_writable($uploadsDir) : is_writable($publicStorageDir),
            'uploads_path' => $uploadsDir,
            'mail_driver' => strtoupper($mailDriver),
            'mail_recipient' => $registrationService->resolveRecipientEmail(),
            'mail_ready' => $mailReady,
            'registration_email_enabled' => $registrationEmailEnabled,
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentRegistrations' => $recentRegistrations,
            'systemHealth' => $systemHealth,
        ]);
    }
}
