<?php

namespace App\Models\Concerns;

use App\Enums\AccountStatus;
use App\Models\AccountStatusLog;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

trait HasAccountStatus
{
    public function statusLogs(): HasMany
    {
        return $this->hasMany(AccountStatusLog::class)->latest();
    }

    public function isActive(): bool
    {
        if ($this->isExpiredBan()) {
            return true;
        }

        return $this->status === AccountStatus::Active;
    }

    public function isBanned(): bool
    {
        return $this->status === AccountStatus::Banned && ! $this->isExpiredBan();
    }

    public function isDeactivated(): bool
    {
        return $this->status === AccountStatus::Inactive;
    }

    public function isExpiredBan(): bool
    {
        return $this->status === AccountStatus::Banned
            && $this->banned_until !== null
            && $this->banned_until->isPast();
    }

    public function deactivate(?string $reason = null, ?int $by = null): void
    {
        $this->transitionTo(AccountStatus::Inactive, $reason, $by);
    }

    public function ban(?string $reason = null, ?int $by = null, ?Carbon $until = null): void
    {
        $this->transitionTo(AccountStatus::Banned, $reason, $by, $until);
    }

    public function reactivate(?string $reason = null, ?int $by = null): void
    {
        $this->transitionTo(AccountStatus::Active, $reason, $by);
    }

    protected function transitionTo(AccountStatus $status, ?string $reason, ?int $by, ?Carbon $until = null): void
    {
        $from = $this->status;

        $this->forceFill([
            'status'       => $status,
            'banned_until' => $status === AccountStatus::Banned ? $until : null,
        ])->save();

        $this->statusLogs()->create([
            'changed_by'  => $by,
            'from_status' => $from instanceof AccountStatus ? $from->value : $from,
            'to_status'   => $status->value,
            'reason'      => $reason,
            'expires_at'  => $until,
        ]);

        if ($status !== AccountStatus::Active && method_exists($this, 'tokens')) {
            $this->tokens()->delete();
        }
    }
}