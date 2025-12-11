<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;

trait HasStatus
{
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 0);
    }

    public function isActive(): bool
    {
        return $this->status === 1;
    }

    public function isInactive(): bool
    {
        return $this->status === 0;
    }

    public function activate(): bool
    {
        $this->status = 1;
        return $this->save();
    }

    public function deactivate(): bool
    {
        $this->status = 0;
        return $this->save();
    }

    public function toggleStatus(): bool
    {
        $this->status = $this->status === 1 ? 0 : 1;
        return $this->save();
    }
}
