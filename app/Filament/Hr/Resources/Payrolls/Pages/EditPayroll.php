<?php

namespace App\Filament\Hr\Resources\Payrolls\Pages;

use App\Filament\Hr\Resources\Payrolls\PayrollResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

// Edit page for updating or deleting an existing payroll record
class EditPayroll extends EditRecord
{
    protected static string $resource = PayrollResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
