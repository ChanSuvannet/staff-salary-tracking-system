<?php

// Define the namespace for this page (Edit page of Leave Types resource)
namespace App\Filament\Resources\LeaveTypes\Pages;

// Import the LeaveType resource
use App\Filament\Resources\LeaveTypes\LeaveTypeResource;

// Import Filament delete action
use Filament\Actions\DeleteAction;

// Import Filament base class for editing records
use Filament\Resources\Pages\EditRecord;

/**
 * Class EditLeaveType
 * 
 * This page is responsible for editing a Leave Type record
 * in the Filament admin panel.
 */
class EditLeaveType extends EditRecord
{
    /**
     * Link this page to the LeaveTypeResource
     */
    protected static string $resource = LeaveTypeResource::class;

    /**
     * Define actions shown in the page header
     * 
     * @return array
     */
    protected function getHeaderActions(): array
    {
        return [
            // Add delete button in the header
            DeleteAction::make(),
        ];
    }
}