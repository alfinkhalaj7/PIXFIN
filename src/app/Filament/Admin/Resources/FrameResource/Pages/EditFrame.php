<?php

namespace App\Filament\Admin\Resources\FrameResource\Pages;

use App\Filament\Admin\Resources\FrameResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFrame extends EditRecord
{
    protected static string $resource = FrameResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
