<?php

namespace App\Filament\Resources\LeaveTypes\Pages;

use App\Filament\Resources\LeaveTypes\LeaveTypeResource;
use Filament\Resources\Pages\CreateRecord;

// Create page for a new leave type

class CreateLeaveType extends CreateRecord
{
    protected static string $resource = LeaveTypeResource::class;
}