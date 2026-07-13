<?php

namespace App\Filament\Resources\Claims\Pages;

use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\Claims\ClaimResource;

class ViewClaim extends ViewRecord
{
    protected static string $resource = ClaimResource::class;


    public function mount($record): void
    {
        parent::mount($record);

        $this->record->update([
            'is_read' => true,
        ]);

        $this->record->refresh();
    }
}