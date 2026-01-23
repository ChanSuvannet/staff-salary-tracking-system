<?php

namespace App\Filament\Hr\Resources\LeaveRequests;

use App\Filament\Hr\Resources\LeaveRequests\Pages\CreateLeaveRequest;
use App\Filament\Hr\Resources\LeaveRequests\Pages\EditLeaveRequest;
use App\Filament\Hr\Resources\LeaveRequests\Pages\ListLeaveRequests;
use App\Filament\Hr\Resources\LeaveRequests\Schemas\LeaveRequestForm;
use App\Filament\Hr\Resources\LeaveRequests\Tables\LeaveRequestsTable;
use App\Models\LeaveRequest;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Forms\Form;
use Filament\Tables\Table;

class LeaveRequestResource extends Resource
{
    protected static ?string $model = LeaveRequest::class;

    protected static ?string $navigationIcon = Heroicon::CalendarDays;

    // Define form schema using a dedicated class
    public static function form(Form $form): Form
    {
        return LeaveRequestForm::configure($form);
    }

    // Configure table layout using a dedicated class
    public static function table(Table $table): Table
    {
        return LeaveRequestsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    // Register pages for the resource
    public static function getPages(): array
    {
        return [
            'index' => ListLeaveRequests::route('/'),
            'create' => CreateLeaveRequest::route('/create'),
            'edit' => EditLeaveRequest::route('/{record}/edit'),
        ];
    }
}