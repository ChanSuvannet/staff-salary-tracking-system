<?php

namespace App\Filament\Hr\Resources\LeaveRequests\Pages;

use App\Filament\Hr\Resources\LeaveRequests\LeaveRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

// Page for editing a leave request, with delete option in header
class EditLeaveRequest extends EditRecord
{
    protected static string $resource = LeaveRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}