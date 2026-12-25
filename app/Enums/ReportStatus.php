<?php

namespace App\Enums;

enum ReportStatus: string
{
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Rejected = 'rejected';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function allowedTransitions(): array
    {
        return [
            self::Pending->value => [self::InProgress->value, self::Resolved->value, self::Rejected->value],
            self::InProgress->value => [self::Resolved->value, self::Rejected->value],
            self::Resolved->value => [self::InProgress->value],
            self::Rejected->value => [self::InProgress->value, self::Resolved->value],
        ];
    }

    public function canTransitionTo(self $to): bool
    {
        return in_array($to->value, self::allowedTransitions()[$this->value] ?? [], true);
    }

    public function isFinal(): bool
    {
        return in_array($this->value, [self::Resolved->value, self::Rejected->value], true);
    }

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::InProgress => 'In progress',
            self::Resolved => 'Resolved',
            self::Rejected => 'Rejected',
        };
    }
}
