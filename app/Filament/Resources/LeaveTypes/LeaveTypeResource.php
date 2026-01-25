<?php

namespace App\Filament\Hr\Resources\LeaveRequests;

use App\Filament\Hr\Resources\LeaveRequests\Pages\CreateLeaveRequest;
use App\Filament\Hr\Resources\LeaveRequests\Pages\EditLeaveRequest;
use App\Filament\Hr\Resources\LeaveRequests\Pages\ListLeaveRequests;
use App\Models\LeaveRequest;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use BackedEnum;
use UnitEnum;

class LeaveRequestResource extends Resource
{
    protected static ?string $model = LeaveRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::CalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Leave Management';

    public static function form(Schema $schema): Schema
    {
        return $schema;
    }

    public static function table(Table $table): Table
    {
        return $table;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLeaveRequests::route('/'),
            'create' => CreateLeaveRequest::route('/create'),
            'edit' => EditLeaveRequest::route('/{record}/edit'),
        ];
    }
}
