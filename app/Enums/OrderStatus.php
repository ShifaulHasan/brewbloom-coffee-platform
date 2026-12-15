<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Brewing = 'brewing';
    case Ready = 'ready';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    // Pending -> Brewing -> Ready -> Completed
    public function next(): ?self
    {
        return match ($this) {
            self::Pending => self::Brewing,
            self::Brewing => self::Ready,
            self::Ready => self::Completed,
            default => null,
        };
    }
}