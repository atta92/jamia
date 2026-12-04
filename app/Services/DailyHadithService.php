<?php

namespace App\Services;

use App\Models\Hadith;
use App\Models\HadithBook;
use App\Models\SiteSetting;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Picks the hadith for the homepage hero.
 *
 * Rotation is deterministic: every visitor sees the same hadith for a given
 * calendar day (site timezone), and it changes at local midnight.
 */
class DailyHadithService
{
    /** Urdu text length window, so the hadith fits the hero card and the 1000×1000 image. */
    private const MIN_URDU_CHARS = 40;

    private const MAX_URDU_CHARS = 450;

    /** Large prime used to spread consecutive days across the pool. */
    private const STRIDE = 7919;

    public static function forHome(SiteSetting $settings): ?Hadith
    {
        if (! $settings->show_daily_hadith) {
            return null;
        }

        if ($settings->rotate_daily_hadith ?? true) {
            $hadith = static::rotatedForToday();
            if ($hadith) {
                return $hadith;
            }
        }

        $pinned = $settings->dailyHadith()->with('book')->first();
        if ($pinned) {
            return $pinned;
        }

        return Hadith::query()
            ->with('book')
            ->where('book_slug', 'sahih-bukhari')
            ->orderBy('id')
            ->first();
    }

    /** Per-request memo: [date => Hadith|false]. Keyed by date so long-running workers roll over. */
    private static array $memo = [];

    private static ?string $tz = null;

    public static function today(): CarbonImmutable
    {
        static::$tz ??= SiteSetting::current()->prayer_timezone ?: 'Asia/Karachi';

        try {
            return CarbonImmutable::now(static::$tz);
        } catch (\Throwable) {
            return CarbonImmutable::now('Asia/Karachi');
        }
    }

    public static function rotatedForToday(): ?Hadith
    {
        $today = static::today();
        $date = $today->toDateString();

        if (array_key_exists($date, static::$memo)) {
            return static::$memo[$date] ?: null;
        }

        // One cache entry holds the whole hadith (with its book) until local midnight,
        // so a normal page view costs a single cache read and no hadith queries.
        $hadith = Cache::remember('daily_hadith:v2:'.$date, $today->endOfDay(), function () use ($today) {
            $count = static::eligible()->count();
            if ($count === 0) {
                return false;
            }

            $dayNumber = intdiv($today->startOfDay()->timestamp + $today->offset, 86400);
            $index = ($dayNumber * self::STRIDE) % $count;
            $id = static::eligible()->orderBy('id')->skip($index)->value('id');

            return $id ? (Hadith::query()->with('book')->find($id) ?? false) : false;
        });

        static::$memo = [$date => $hadith];

        return $hadith ?: null;
    }

    private static function eligible(): Builder
    {
        $length = DB::connection()->getDriverName() === 'sqlite' ? 'LENGTH' : 'CHAR_LENGTH';

        return Hadith::query()
            ->whereNotNull('hadith_urdu')
            ->whereRaw("{$length}(hadith_urdu) BETWEEN ? AND ?", [self::MIN_URDU_CHARS, self::MAX_URDU_CHARS])
            ->whereNotIn('book_slug', HadithBook::FRONTEND_HIDDEN_SLUGS);
    }
}
