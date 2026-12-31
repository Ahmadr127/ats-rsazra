<?php

namespace App\Http\Controllers;

use App\Enums\EmploymentType;
use App\Enums\ProgramCategory;
use App\Enums\VacancyStatus;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\LandingHighlight;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Models\Unit;
use App\Models\Vacancy;
use App\Services\CareerSeo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CareerController extends Controller
{
    /**
     * Landing page utama (statis, mengikuti tata letak career.astra.co.id).
     */
    public function landing(CareerSeo $seo): View
    {
        $totalRoles = (int) Vacancy::query()->publiclyListed()->count();

        $units = Unit::query()
            ->withCount(['vacancies as published_count' => fn ($q) => $q->publiclyListed()])
            ->orderBy('nama')
            ->get();

        $latestTitles = Vacancy::query()->publiclyListed()
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->limit(3)
            ->pluck('judul_posisi');

        $tokenValues = $seo->values($totalRoles, $units->count(), $latestTitles);

        $seoTitle = $seo->title((string) SiteSetting::get('seo_title', ''), $tokenValues);
        $seoDescription = $seo->description(
            (string) SiteSetting::get('seo_description', ''),
            $seo->hero((string) SiteSetting::get('hero_lede', ''), $tokenValues),
            $tokenValues,
        );

        $highlights = Schema::hasTable('landing_highlights') ? LandingHighlight::query()->active()->ordered()->get() : collect();
        $activities = Schema::hasTable('programs') ? Program::query()->active()->category(ProgramCategory::Activity)->ordered()->limit(8)->get() : collect();
        $events = Schema::hasTable('programs') ? Program::query()->active()->category(ProgramCategory::Event)->ordered()->limit(8)->get() : collect();

        return view('career.landing', [
            'active' => 'home',
            'totalRoles' => $totalRoles,
            'units' => $units,
            'highlights' => $highlights,
            'activities' => $activities,
            'events' => $events,
            'landingHeroTitle' => (string) SiteSetting::get('landing_hero_title', 'Mari Membangun Masa Depan Bersama'),
            'landingHeroSubtitle' => (string) SiteSetting::get('landing_hero_subtitle', 'Bergabunglah dengan tim kami untuk menciptakan perubahan yang berarti.'),
            'landingHeroImage' => SiteSetting::get('landing_hero_image'),
            'videoTitle' => (string) SiteSetting::get('landing_video_title', 'Mulailah Kariermu Bersama Azra!'),
            'videoDescription' => (string) SiteSetting::get('landing_video_description', ''),
            'videoThumbnail' => SiteSetting::get('landing_video_thumbnail'),
            'videoUrl' => SiteSetting::get('landing_video_url'),
            'activityTitle' => (string) SiteSetting::get('landing_activity_title', 'Aktivitas'),
            'activityDescription' => (string) SiteSetting::get('landing_activity_description', ''),
            'eventTitle' => (string) SiteSetting::get('landing_event_title', 'Event'),
            'eventDescription' => (string) SiteSetting::get('landing_event_description', ''),
            'seoTitle' => $seoTitle,
            'seoDescription' => $seoDescription,
            'robots' => 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1',
            'canonical' => route('home'),
        ]);
    }

    public function lowongan(Request $request, CareerSeo $seo): View
    {
        $q = trim((string) $request->query('q', ''));
        $unitFilter = array_filter(array_map('intval', (array) $request->query('unit', [])));
        $typeFilter = array_filter((array) $request->query('type', []));

        $query = Vacancy::with('unit')->publiclyListed();
        if ($q !== '') {
            $escaped = addcslashes($q, '%_\\');
            $query->whereRaw('LOWER(judul_posisi) LIKE ?', ['%'.strtolower($escaped).'%']);
        }
        if (! empty($unitFilter)) {
            $query->whereIn('unit_id', $unitFilter);
        }
        if (! empty($typeFilter)) {
            $query->whereIn('jenis_pekerjaan', $typeFilter);
        }

        $vacancies = (clone $query)
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->paginate(9)
            ->withQueryString();

        $total = (int) (clone $query)->count();
        $units = Unit::whereHas('vacancies', fn ($q2) => $q2->publiclyListed())->orderBy('nama')->get();
        $latestTitles = Vacancy::query()->publiclyListed()->orderByRaw('COALESCE(published_at, created_at) DESC')->limit(3)->pluck('judul_posisi');
        $tokenValues = $seo->values($total, $units->count(), $latestTitles);

        $isFiltered = $q !== '' || ! empty($unitFilter) || ! empty($typeFilter);

        return view('career.lowongan', [
            'active' => 'lowongan',
            'vacancies' => $vacancies,
            'total' => $total,
            'shown' => $vacancies->count(),
            'units' => $units,
            'unitFilter' => $unitFilter,
            'typeFilter' => $typeFilter,
            'q' => $q,
            'employmentTypes' => EmploymentType::cases(),
            'bannerTitle' => (string) SiteSetting::get('lowongan_banner_title', 'Lowongan Kerja'),
            'bannerDescription' => (string) SiteSetting::get('lowongan_banner_description', 'Temukan posisi yang sesuai dengan minat dan keahlian Anda.'),
            'seoTitle' => $seo->title((string) SiteSetting::get('lowongan_seo_title', 'Lowongan Kerja - RS Azra'), $tokenValues),
            'seoDescription' => $seo->description((string) SiteSetting::get('lowongan_seo_description', ''), (string) SiteSetting::get('lowongan_banner_description', ''), $tokenValues),
            'robots' => ($isFiltered || $vacancies->currentPage() > 1) ? 'noindex,follow' : 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1',
            'canonical' => route('lowongan-kerja.index'),
        ]);
    }

    public function lowonganDetail(string $slug): View
    {
        $vacancy = Vacancy::with('unit')->where('slug', $slug)->firstOrFail();
        abort_unless(
            $vacancy->status === VacancyStatus::Published && $vacancy->tenggat_lamaran->gte(now()->startOfDay()),
            404,
        );

        $related = Vacancy::with('unit')->publiclyListed()
            ->where('id', '!=', $vacancy->id)
            ->where(function ($q) use ($vacancy) {
                $q->where('unit_id', $vacancy->unit_id)->orWhere('lulusan', $vacancy->lulusan);
            })
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->limit(3)
            ->get();

        return view('career.lowongan-detail', [
            'active' => 'lowongan',
            'slug' => $slug,
            'vacancy' => $vacancy,
            'relatedVacancies' => $related,
            'seoTitle' => $vacancy->seo_title ?: ($vacancy->judul_posisi.' - RS Azra'),
            'seoDescription' => $vacancy->meta_description ?: str($vacancy->deskripsi_pekerjaan)->stripTags()->squish()->limit(160)->toString(),
            'canonical' => route('lowongan-kerja.show', ['slug' => $slug]),
        ]);
    }

    public function programKami(CareerSeo $seo): View
    {
        $programs = Schema::hasTable('programs')
            ? Program::query()->active()->category(ProgramCategory::Program)->ordered()->get()
            : collect();

        return view('career.program-kami', [
            'active' => 'program',
            'programs' => $programs,
            'bannerTitle' => (string) SiteSetting::get('program_banner_title', 'Program Kami'),
            'bannerDescription' => (string) SiteSetting::get('program_banner_description', 'Ikuti kegiatan dan program yang diselenggarakan oleh RS Azra.'),
            'seoTitle' => (string) SiteSetting::get('program_seo_title', 'Program Kami - RS Azra'),
            'seoDescription' => (string) SiteSetting::get('program_seo_description', 'Ikuti kegiatan dan program yang diselenggarakan oleh RS Azra.'),
            'canonical' => route('program.index'),
        ]);
    }

    public function pusatBantuan(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $categories = Schema::hasTable('faq_categories')
            ? FaqCategory::query()->active()->ordered()->with(['activeFaqs'])->get()
            : collect();
        $popularFaqs = Schema::hasTable('faqs')
            ? Faq::query()->active()->popular()->ordered()->limit(10)->get()
            : collect();

        if ($q !== '' && Schema::hasTable('faqs')) {
            $escaped = addcslashes($q, '%_\\');
            $like = '%'.strtolower($escaped).'%';
            $popularFaqs = Faq::query()->active()
                ->where(function ($qq) use ($like) {
                    $qq->whereRaw('LOWER(pertanyaan) LIKE ?', [$like])->orWhereRaw('LOWER(jawaban) LIKE ?', [$like]);
                })
                ->ordered()->limit(20)->get();
        }

        return view('career.pusat-bantuan', [
            'active' => 'bantuan',
            'q' => $q,
            'categories' => $categories,
            'popularFaqs' => $popularFaqs,
            'bannerTitle' => (string) SiteSetting::get('bantuan_banner_title', 'Pusat Bantuan'),
            'bannerDescription' => (string) SiteSetting::get('bantuan_banner_description', 'Temukan jawaban atas pertanyaan seputar rekrutmen di RS Azra.'),
            'seoTitle' => (string) SiteSetting::get('bantuan_seo_title', 'Pusat Bantuan - RS Azra'),
            'seoDescription' => (string) SiteSetting::get('bantuan_seo_description', 'Temukan jawaban atas pertanyaan seputar rekrutmen dan lowongan di RS Azra.'),
            'canonical' => route('bantuan.index'),
        ]);
    }

    public function index(CareerSeo $seo): View
    {
        $q = trim((string) request('q', ''));
        $unitFilter = array_filter(array_map('intval', (array) request('unit', [])));
        $typeFilter = array_filter((array) request('type', []));

        $query = Vacancy::with('unit')->publiclyListed();

        if ($q !== '') {
            $escaped = addcslashes($q, '%_\\');
            $query->whereRaw('LOWER(judul_posisi) LIKE ?', ['%'.strtolower($escaped).'%']);
        }

        if (! empty($unitFilter)) {
            $query->whereIn('unit_id', $unitFilter);
        }

        if (! empty($typeFilter)) {
            $query->whereIn('jenis_pekerjaan', $typeFilter);
        }

        $vacancies = (clone $query)
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->paginate(8)
            ->withQueryString();

        // Satu agregasi dipakai untuk total posisi sekaligus jumlah per jenis.
        $typeCounts = Vacancy::query()->publiclyListed()
            ->selectRaw('jenis_pekerjaan, count(*) as count')
            ->groupBy('jenis_pekerjaan')
            ->pluck('count', 'jenis_pekerjaan');
        $totalRoles = (int) $typeCounts->sum();

        $units = Unit::whereHas('vacancies', fn ($q) => $q->publiclyListed())
            ->withCount(['vacancies as published_count' => fn ($q) => $q->publiclyListed()])
            ->orderBy('nama')
            ->get();

        $latestTitles = Vacancy::query()->publiclyListed()
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->limit(3)
            ->pluck('judul_posisi');

        $employmentTypes = EmploymentType::cases();
        $tokenValues = $seo->values($totalRoles, $units->count(), $latestTitles);

        $heroEyebrow = SiteSetting::get('hero_eyebrow', 'RS Azra · Karier');
        $heroTitle = SiteSetting::get('hero_title', 'Bergabung dalam karya penyembuhan yang bermakna.');
        $heroLede = $seo->hero((string) SiteSetting::get('hero_lede', ''), $tokenValues);
        $seoTitle = $seo->title((string) SiteSetting::get('seo_title', ''), $tokenValues);
        $seoDescription = $seo->description(
            (string) SiteSetting::get('seo_description', ''),
            $heroLede,
            $tokenValues,
        );

        $isFiltered = $q !== '' || ! empty($unitFilter) || ! empty($typeFilter);
        $robots = ($isFiltered || $vacancies->currentPage() > 1)
            ? 'noindex,follow'
            : 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1';

        return view('career.index', compact(
            'vacancies',
            'totalRoles',
            'units',
            'typeCounts',
            'employmentTypes',
            'unitFilter',
            'typeFilter',
            'heroEyebrow',
            'heroTitle',
            'heroLede',
            'seoTitle',
            'seoDescription',
            'robots',
        ));
    }

    public function show(Vacancy $vacancy): View
    {
        abort_unless(
            $vacancy->status === VacancyStatus::Published
            && $vacancy->tenggat_lamaran->gte(now()->startOfDay()),
            404,
        );

        $vacancy->load('unit', 'workflowTemplateSnapshot');

        return view('career.show', compact('vacancy'));
    }
}
