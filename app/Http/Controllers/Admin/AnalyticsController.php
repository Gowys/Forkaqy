<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsSnapshot;
use App\Models\LinkClick;
use App\Models\PageView;
use App\Models\Product;
use App\Models\WhatsappClick;
use App\Models\NavbarClick;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function dashboard(Request $request)
    {
        // Default date range - last 30 days
        $startDate = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))
            : Carbon::now()->subDays(30);

        $endDate = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))
            : Carbon::now();

        // // Total views
        // $totalViews = PageView::whereBetween('created_at', [$startDate, $endDate])->count();

        // Total navbar clicks
        $totalNavbarClicks = NavbarClick::whereBetween('created_at', [$startDate, $endDate])->count();

        // Total impressions (page loads where links were visible)
        // $totalImpressions =  $totalNavbarClicks ; // Simplification
        // (eassy)
        $totalImpressions = PageView::whereBetween('created_at', [$startDate, $endDate])->count();
        // // (complete)
        // $ctaImpressions = PageView::whereBetween('created_at', [$startDate, $endDate])
        //     ->where('page_url', '/') // atau halaman tertentu
        //     ->count();

        // Total link clicks
        // $totalClicks = LinkClick::whereBetween('created_at', [$startDate, $endDate])->count();
        // (eassy)
        $totalClicks = LinkClick::whereBetween('created_at', [$startDate, $endDate])->count()
            + WhatsappClick::whereBetween('created_at', [$startDate, $endDate])->count()
            + NavbarClick::whereBetween('created_at', [$startDate, $endDate])->count();
        // // (complete)
        // $ctaClicks = LinkClick::whereBetween('created_at', [$startDate, $endDate])
        //     ->where('link_type', 'cta')
        //     ->count();

        // Click-through rate (CTR)
        // $ctr = $totalImpressions > 0 ? ($totalClicks / $totalImpressions) * 100 : 0;
        // (eassy)
        $ctrAll = $totalImpressions > 0 ? ($totalClicks / $totalImpressions) * 100 : 0;
        // // (complete)
        // $ctaCtr = $ctaImpressions > 0 ? ($ctaClicks / $ctaImpressions) * 100 : 0;

        // WhatsApp clicks
        $whatsappClicks = WhatsappClick::whereBetween('created_at', [$startDate, $endDate])->count();

        // Top performing links
        $topLinks = LinkClick::selectRaw('link_url, link_type, COUNT(*) as click_count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('link_url', 'link_type')
            ->orderByDesc('click_count')
            ->limit(5)
            ->get();

        // Top performing products
        $topProducts = Product::withCount([
            'linkClicks' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
        ])
            ->orderByDesc('link_clicks_count')
            ->limit(5)
            ->get();

        // Historical snapshots
        $snapshots = AnalyticsSnapshot::orderByDesc('created_at')->get();

        // Traffic data for chart - daily breakdown
        $trafficData = $this->getTrafficData($startDate, $endDate);

        // Debug data sebelum dikirim ke view
        logger()->debug('Traffic Data:', $trafficData);

        return view('admin.dashboard-landing', compact(
            // 'totalViews',
            'totalNavbarClicks',
            // 'totalClicks',
            // 'ctr',
            'ctrAll', //eassy
            // 'ctaCtr', //complete
            'whatsappClicks',
            'topLinks',
            'topProducts',
            'snapshots',
            'startDate',
            'endDate',
            'trafficData'
        ));
    }

    protected function getTrafficData($startDate, $endDate)
    {
        // Get daily page views
        $pageViews = PageView::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        // Get daily link clicks
        $linkClicks = LinkClick::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        // Get daily WhatsApp clicks
        $whatsappClicks = WhatsappClick::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        // Generate date range for the period
        $dates = [];
        $currentDate = clone $startDate;

        while ($currentDate <= $endDate) {
            $dateString = $currentDate->format('Y-m-d');
            $dates[] = [
                'date' => $dateString,
                'label' => $currentDate->format('M d'),
                'page_views' => $pageViews->get($dateString)->count ?? 0,
                'link_clicks' => $linkClicks->get($dateString)->count ?? 0,
                'whatsapp_clicks' => $whatsappClicks->get($dateString)->count ?? 0
            ];

            $currentDate->addDay();
        }

        return [
            'labels' => array_column($dates, 'label'),
            'datasets' => [
                [
                    'label' => 'Page Views',
                    'data' => array_column($dates, 'page_views'),
                    'borderColor' => '#3e95cd',
                    'fill' => true
                ],
                [
                    'label' => 'Link Clicks',
                    'data' => array_column($dates, 'link_clicks'),
                    'borderColor' => '#8e5ea2',
                    'fill' => true
                ],
                [
                    'label' => 'WhatsApp Clicks',
                    'data' => array_column($dates, 'whatsapp_clicks'),
                    'borderColor' => '#3cba9f',
                    'fill' => true
                ]
            ]
        ];
    }

    public function saveSnapshot(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);

        // Calculate metrics for the period
        $totalViews = PageView::whereBetween('created_at', [$startDate, $endDate])->count();
        $totalClicks = LinkClick::whereBetween('created_at', [$startDate, $endDate])->count();
        $totalImpressions = $totalViews; // Simplification
        $ctr = $totalImpressions > 0 ? ($totalClicks / $totalImpressions) * 100 : 0;
        $whatsappClicks = WhatsappClick::whereBetween('created_at', [$startDate, $endDate])->count();

        // Get top links
        $topLinks = LinkClick::selectRaw('link_url, link_type, COUNT(*) as click_count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('link_url', 'link_type')
            ->orderByDesc('click_count')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'url' => $item->link_url,
                    'type' => $item->link_type,
                    'clicks' => $item->click_count
                ];
            });

        // Get top products
        $topProducts = Product::withCount([
            'linkClicks' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
        ])
            ->orderByDesc('link_clicks_count')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'clicks' => $item->link_clicks_count
                ];
            });

        // Create snapshot
        $snapshot = AnalyticsSnapshot::create([
            'total_views' => $totalViews,
            'click_through_rate' => $ctr,
            'whatsapp_clicks' => $whatsappClicks,
            'top_links' => $topLinks,
            'top_products' => $topProducts,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Analytics snapshot saved successfully!');
    }

    public function resetData(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);

        // Delete data in the specified range
        PageView::whereBetween('created_at', [$startDate, $endDate])->delete();
        LinkClick::whereBetween('created_at', [$startDate, $endDate])->delete();
        WhatsappClick::whereBetween('created_at', [$startDate, $endDate])->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Analytics data reset successfully!');
    }

    // Delete data history
    public function deleteSnapshot($id)
    {
        $snapshot = AnalyticsSnapshot::findOrFail($id);
        $snapshot->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Snapshot deleted successfully!');
    }
}