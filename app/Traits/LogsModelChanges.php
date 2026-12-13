
<?php

namespace App\Traits;

use App\Observers\ModelChangeObserver;

trait LogsModelChanges
{
    /**
     * Register the model change observer.
     */
    protected static function bootLogsModelChanges(): void
    {
        static::observe(ModelChangeObserver::class);
    }
}
