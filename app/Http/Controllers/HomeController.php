<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $settings = SiteSetting::query()->pluck('value', 'key');

        return view('home', [
            'sambutan' => $settings->get('sambutan', ''),
            'visi' => $settings->get('visi', ''),
            'missions' => SiteSetting::parseMissions($settings->get('misi')),
            'news' => News::query()
                ->published()
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(3)
                ->get(),
            'announcements' => Announcement::query()
                ->published()
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(3)
                ->get(),
            'studyPrograms' => StudyProgram::query()
                ->orderBy('id')
                ->limit(4)
                ->get(),
            'facilities' => Facility::query()
                ->orderBy('id')
                ->limit(3)
                ->get(),
            'latestMaterials' => TeachingMaterial::query()
                ->with('studyProgram')
                ->published()
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->limit(3)
                ->get(),
        ]);
    }
}
