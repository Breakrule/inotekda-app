<?php

namespace App\Observers;

use App\Models\Inovasi;
use Illuminate\Support\Facades\Cache;

class InovasiObserver
{
    /**
     * Cache keys that depend on innovation data.
     *
     * @var array<int, string>
     */
    private array $cacheKeys = [
        'portal_statistics',
        'portal_featured_inovasis_v2',
        'portal_map_locations_v2',
        'portal_opd_list',
    ];

    /**
     * Invalidate all portal-related cached metrics and datasets.
     */
    private function flushPortalCaches(): void
    {
        foreach ($this->cacheKeys as $key) {
            Cache::forget($key);
        }
    }

    /**
     * Handle the Inovasi "saved" event (covers created and updated).
     */
    public function saved(Inovasi $inovasi): void
    {
        $this->flushPortalCaches();
    }

    /**
     * Handle the Inovasi "deleted" event.
     */
    public function deleted(Inovasi $inovasi): void
    {
        $this->flushPortalCaches();
    }

    /**
     * Handle the Inovasi "restored" event.
     */
    public function restored(Inovasi $inovasi): void
    {
        $this->flushPortalCaches();
    }

    /**
     * Handle the Inovasi "forceDeleted" event.
     */
    public function forceDeleted(Inovasi $inovasi): void
    {
        $this->flushPortalCaches();
    }
}
