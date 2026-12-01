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
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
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

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentRegistrations' => $recentRegistrations,
        ]);
    }
}
