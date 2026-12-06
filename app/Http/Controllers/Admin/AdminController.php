<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Analytics;
use App\Models\Galeria;
use App\Models\GaleriaGb;
use App\Models\Newsletter;
use App\Models\NewsletterCat;
use Carbon\Carbon;
use Spatie\Analytics\Period;

class AdminController extends Controller
{
    public function home()
    {
        //Users
        $time = User::where('admin', 1)->orWhere('editor', 1)->count();
        $usersAvailable = User::where('client', 1)->available()->count();
        $usersUnavailable = User::where('client', 1)->unavailable()->count();
        //Galerias
        $galeriasAvailable = Galeria::available()->count();
        $galeriasUnavailable = Galeria::unavailable()->count();
        $galeriasImages = GaleriaGb::count();        
        //Newsletter
        $listas = NewsletterCat::count();
        $emails = Newsletter::count();
        $emailsCount = Newsletter::get(); 
        //Analytics (GA4)
        $analyticsError = null;
        $analyticsMensal = ['labels' => [], 'visitantes' => [], 'pageviews' => []];
        $analyticsDispositivos = ['labels' => [], 'valores' => []];
        $topPaginas = collect();

        try {
            $periodo = Period::months(6);

            // activeUsers/screenPageViews agrupados por mês (evita o limite de 20 dias
            // do fetchTotalVisitorsAndPageViews e o formato antigo ga:* da Universal Analytics).
            $visitasPorMes = Analytics::get(
                $periodo,
                ['activeUsers', 'screenPageViews'],
                ['yearMonth'],
                12
            )->sortBy('yearMonth')->values();

            foreach ($visitasPorMes as $linha) {
                $analyticsMensal['labels'][] = Carbon::createFromFormat('Ym', $linha['yearMonth'])->format('m/Y');
                $analyticsMensal['visitantes'][] = (int) $linha['activeUsers'];
                $analyticsMensal['pageviews'][] = (int) $linha['screenPageViews'];
            }

            $dispositivos = Analytics::get(
                $periodo,
                ['activeUsers'],
                ['deviceCategory'],
                10
            )->sortByDesc('activeUsers')->values();

            foreach ($dispositivos as $dispositivo) {
                $analyticsDispositivos['labels'][] = match ($dispositivo['deviceCategory']) {
                    'desktop' => 'Desktop',
                    'mobile' => 'Celular',
                    'tablet' => 'Tablet',
                    default => ucfirst($dispositivo['deviceCategory']),
                };
                $analyticsDispositivos['valores'][] = (int) $dispositivo['activeUsers'];
            }

            $topPaginas = Analytics::fetchMostVisitedPages(Period::months(1), 5);
        } catch (\Throwable $e) {
            Log::warning('Falha ao carregar dados do Google Analytics: ' . $e->getMessage());
            $analyticsError = 'Não foi possível carregar os dados do Google Analytics agora.';
        }

        return view('admin.dashboard',[
            //Newsletter
            'listas' => $listas,
            'emails' => $emails,
            'emailsCount' => $emailsCount->sum('count'),
            'time' => $time,
            'usersAvailable' => $usersAvailable,
            'usersUnavailable' => $usersUnavailable,
            //Galerias
            'galeriasAvailable' => $galeriasAvailable,
            'galeriasUnavailable' => $galeriasUnavailable,
            'galeriasImages' => $galeriasImages,
            
            //Analytics
            'analyticsMensal' => $analyticsMensal,
            'analyticsDispositivos' => $analyticsDispositivos,
            'topPaginas' => $topPaginas,
            'analyticsError' => $analyticsError,
        ]);
    }
}
