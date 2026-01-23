<?php

namespace App\Filament\Hr\Resources\Payrolls\Pages;

use App\Filament\Hr\Resources\Payrolls\PayrollResource;
use Filament\Resources\Pages\CreateRecord;

// Create page for adding a new payroll record
class CreatePayroll extends CreateRecord
{
    protected static string $resource = PayrollResource::class;
}
