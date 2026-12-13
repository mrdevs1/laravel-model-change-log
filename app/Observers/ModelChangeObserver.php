
<?php

namespace App\Observers;

use App\Models\ModelChangeLog;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;
use Illuminate\Database\Eloquent\Model;

class ModelChangeObserver implements ShouldHandleEventsAfterCommit
{
    /**
     * Attributes that must never be recorded.
     */
    protected array $excludedAttributes = [
        'password',
        'remember_token',
        'api_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    public function created(Model $model): void
    {
        $this->record(
            $model,
            'created',
            [],
            $model->getAttributes()
        );
    }

    public function updated(Model $model): void
    {
        $changes = $model->getChanges();

        $oldValues = [];
        $newValues = [];

        foreach (array_keys($changes) as $attribute) {
            if ($this->isExcluded($attribute)) {
                continue;
            }

            $oldValues[$attribute] = $model->getRawOriginal($attribute);
            $newValues[$attribute] = $model->getAttribute($attribute);
        }

        if ($newValues === []) {
            return;
        }

        $this->record(
            $model,
            'updated',
            $oldValues,
            $newValues
        );
    }

    public function deleted(Model $model): void
    {
        $this->record(
            $model,
            'deleted',
            $model->getOriginal(),
            []
        );
    }

    protected function record(
        Model $model,
        string $event,
        array $oldValues,
        array $newValues
    ): void {
        $oldValues = $this->filterAttributes($oldValues);
        $newValues = $this->filterAttributes($newValues);

        ModelChangeLog::create([
            'subject_type' => $model::class,
            'subject_id' => $model->getKey(),
            'event' => $event,
            'old_values' => $oldValues ?: null,
            'new_values' => $newValues ?: null,
            'user_id' => auth()->id(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    protected function filterAttributes(array $attributes): array
    {
        return array_filter(
            $attributes,
            fn ($value, $key) => ! $this->isExcluded($key),
            ARRAY_FILTER_USE_BOTH
        );
    }

    protected function isExcluded(string $attribute): bool
    {
        return in_array(
            $attribute,
            $this->excludedAttributes,
            true
        ) || in_array($attribute, [
            'id',
            'created_at',
            'updated_at',
            'deleted_at',
        ], true);
    }
}
