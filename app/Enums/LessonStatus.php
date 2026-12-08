<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum LessonStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case Uploading = 'uploading';
    case Ready = 'ready';
    case Failed = 'failed';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'Belum ada video',
            self::Uploading => 'Uploading',
            self::Ready => 'Ready',
            self::Failed => 'Failed',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'gray',
            self::Uploading => 'warning',
            self::Ready => 'success',
            self::Failed => 'danger',
        };
    }

    public function isReady(): bool
    {
        return $this === self::Ready;
    }
}
