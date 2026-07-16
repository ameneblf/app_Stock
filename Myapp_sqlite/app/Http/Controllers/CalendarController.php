<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use IntlCalendar;

class CalendarController extends Controller
{
    public function index()
    {
        // جيب جميع الحركات مع المنتج
        $movements = StockMovement::with(['product', 'user'])
            ->whereIn('type', ['IN', 'OUT'])
            ->get();

        // المنتجات اللي وصلات للـ minimum
        $lowStockProducts = Product::whereColumn('quantity', '<=', 'minimum_quantity')
            ->where('status', 1)
            ->get();

        $years = $this->calendarYears($movements);
        $holidays = $this->moroccoHolidays($years);

        // بناء events للـ calendar
        $events = collect();

        // ── Stock IN (أخضر) ──────────────────────────────────────────────────
        foreach ($movements->where('type', 'IN') as $m) {
            $date = optional($m->date_entre_stock)->format('Y-m-d')
                  ?? $m->created_at->format('Y-m-d');

            $events->push([
                'id'          => 'in-' . $m->id,
                'calendarId'  => 'IN',
                'title'       => ($m->product->name ?? '—') . ' +' . $m->quantity,
                'category'    => 'allday',
                'start'       => $date,
                'end'         => $date,
                'bgColor'     => '#6B4F3A',
                'borderColor' => '#C2A99A',
                'color'       => '#ffffff',
                'raw'         => [
                    'type'       => 'IN',
                    'product'    => $m->product->name ?? '—',
                    'quantity'   => $m->quantity,
                    'bon'        => $m->bon_number ?? '—',
                    'user'       => $m->user->name ?? '—',
                ],
            ]);
        }

        // ── Stock OUT (أحمر) ─────────────────────────────────────────────────
        foreach ($movements->where('type', 'OUT') as $m) {
            $date = optional($m->date_sortee_stock)->format('Y-m-d')
                  ?? $m->created_at->format('Y-m-d');

            $events->push([
                'id'          => 'out-' . $m->id,
                'calendarId'  => 'OUT',
                'title'       => ($m->product->name ?? '—') . ' -' . $m->quantity,
                'category'    => 'allday',
                'start'       => $date,
                'end'         => $date,
                'bgColor'     => '#D4C9B8',
                'borderColor' => '#9f714a',
                'color'       => '#ffffff',
                'raw'         => [
                    'type'        => 'OUT',
                    'product'     => $m->product->name ?? '—',
                    'quantity'    => $m->quantity,
                    'bon'         => $m->delivery_note_number ?? '—',
                    'order_note'  => $m->order_note_number ?? '—',
                    'block'       => $m->block_number ?? '—',
                    'price_total' => $m->price_total ?? '—',
                    'price_paid'  => $m->price_paid ?? '—',
                    'price_rest'  => $m->price_rest ?? '—',
                    'user'        => $m->user->name ?? '—',
                ],
            ]);
        }

        // ── Low Stock Alerts (برتقالي) ────────────────────────────────────────
        $today = now()->format('Y-m-d');
        foreach ($lowStockProducts as $p) {
            $events->push([
                'id'          => 'low-' . $p->id,
                'calendarId'  => 'LOW',
                'title'       => '⚠ ' . $p->name . ' — stock bas (' . $p->quantity . ')',
                'category'    => 'allday',
                'start'       => $today,
                'end'         => $today,
                'bgColor'     => '#9f714a',
                'borderColor' => '#805538',
                'color'       => '#ffffff',
                'raw'         => [
                    'type'    => 'LOW',
                    'product' => $p->name,
                    'stock'   => $p->quantity,
                    'min'     => $p->minimum_quantity,
                ],
            ]);
        }

        foreach ($holidays as $holiday) {
            $events->push([
                'id'          => 'holiday-' . $holiday['date'] . '-' . md5($holiday['title']),
                'calendarId'  => 'HOLIDAY',
                'title'       => $holiday['title'],
                'category'    => 'allday',
                'start'       => $holiday['date'],
                'end'         => $holiday['date'],
                'bgColor'     => '#C2A99A',
                'borderColor' => '#12352f',
                'color'       => '#ffffff',
                'raw'         => [
                    'type'  => 'HOLIDAY',
                    'name'  => $holiday['title'],
                    'date'  => $holiday['date'],
                    'kind'  => $holiday['kind'],
                ],
            ]);
        }

        return view('calendar.index', [
            'events' => $events->values()->toJson(),
            'calendarStats' => [
                'in' => $movements->where('type', 'IN')->count(),
                'out' => $movements->where('type', 'OUT')->count(),
                'low' => $lowStockProducts->count(),
                'holidays' => $holidays
                    ->filter(fn ($holiday) => Carbon::parse($holiday['date'])->year === now()->year)
                    ->count(),
            ],
            'calendarDayNames' => $this->dayNames(),
            'calendarLocale' => app()->getLocale() === 'ar' ? 'ar-MA' : (app()->getLocale() === 'fr' ? 'fr-MA' : 'en-US'),
        ]);
    }

    private function calendarYears(Collection $movements): array
    {
        $years = collect(range(now()->year - 2, now()->year + 3));

        foreach ($movements as $movement) {
            $date = $movement->date_entre_stock
                ?? $movement->date_sortee_stock
                ?? $movement->created_at;

            if ($date) {
                $years->push(Carbon::parse($date)->year);
            }
        }

        return $years->unique()->sort()->values()->all();
    }

    private function moroccoHolidays(array $years): Collection
    {
        $fixedHolidays = [
            '01-01' => 'holiday_new_year',
            '01-11' => 'holiday_independence_manifesto',
            '01-14' => 'holiday_amazigh_new_year',
            '05-01' => 'holiday_labour_day',
            '07-30' => 'holiday_throne_day',
            '08-14' => 'holiday_oued_eddahab',
            '08-20' => 'holiday_revolution',
            '08-21' => 'holiday_youth_day',
            '10-31' => 'holiday_unity_day',
            '11-06' => 'holiday_green_march',
            '11-18' => 'holiday_independence_day',
        ];

        $holidays = collect();

        foreach ($years as $year) {
            foreach ($fixedHolidays as $monthDay => $translationKey) {
                $holidays->push([
                    'date' => $year . '-' . $monthDay,
                    'title' => __('app.' . $translationKey),
                    'kind' => __('app.public_holiday'),
                ]);
            }
        }

        $hijriYears = range(min($years) - 581, max($years) - 578);
        $movableHolidays = [
            ['month' => 0, 'day' => 1, 'key' => 'holiday_hijri_new_year'],
            ['month' => 2, 'day' => 12, 'key' => 'holiday_prophet_birthday'],
            ['month' => 2, 'day' => 13, 'key' => 'holiday_prophet_birthday_2'],
            ['month' => 9, 'day' => 1, 'key' => 'holiday_eid_fitr'],
            ['month' => 9, 'day' => 2, 'key' => 'holiday_eid_fitr_2'],
            ['month' => 11, 'day' => 10, 'key' => 'holiday_eid_adha'],
            ['month' => 11, 'day' => 11, 'key' => 'holiday_eid_adha_2'],
        ];

        foreach ($hijriYears as $hijriYear) {
            foreach ($movableHolidays as $holiday) {
                $date = $this->islamicToGregorian($hijriYear, $holiday['month'], $holiday['day']);

                if (!in_array((int) substr($date, 0, 4), $years, true)) {
                    continue;
                }

                $holidays->push([
                    'date' => $date,
                    'title' => __('app.' . $holiday['key']),
                    'kind' => __('app.religious_holiday'),
                ]);
            }
        }

        return $holidays
            ->unique(fn ($holiday) => $holiday['date'] . $holiday['title'])
            ->sortBy('date')
            ->values();
    }

    private function islamicToGregorian(int $year, int $month, int $day): string
    {
        $calendar = IntlCalendar::createInstance('UTC', 'en_US@calendar=islamic-civil');
        $calendar->clear();
        $calendar->set(IntlCalendar::FIELD_YEAR, $year);
        $calendar->set(IntlCalendar::FIELD_MONTH, $month);
        $calendar->set(IntlCalendar::FIELD_DAY_OF_MONTH, $day);

        return gmdate('Y-m-d', (int) ($calendar->getTime() / 1000));
    }

    private function dayNames(): array
    {
        return match (app()->getLocale()) {
            'ar' => ['الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'],
            'fr' => ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'],
            default => ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
        };
    }
}
