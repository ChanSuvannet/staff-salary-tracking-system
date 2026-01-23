<?php

namespace App\Filament\Hr\Resources\LeaveRequests\Schemas;

use Carbon\Carbon;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Form;

class LeaveRequestForm
{
    // Configures the form for creating/editing leave requests
    public static function configure(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('leave_type_id')
                    ->relationship('leaveType', 'name')
                    ->preload()
                    ->searchable()
                    ->required(),
                DatePicker::make('start_date')
                    ->live()
                    ->required()
                    ->afterStateUpdated(fn($state, $set, $get) => self::calculateDays($set, $get)),
                DatePicker::make('end_date')
                    ->live()
                    ->required()
                    ->afterStateUpdated(fn($state, $set, $get) => self::calculateDays($set, $get)),
                TextInput::make('days')
                    ->required()
                    ->disabled()
                    ->dehydrated()
                    ->numeric(),
                Textarea::make('reason')
                    ->required()
                    ->columnSpanFull(),
                Select::make('status')
                    ->options(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'])
                    ->default('pending')
                    ->live()
                    ->required(),
                DateTimePicker::make('approved_at'),
                Textarea::make('rejection_reason')
                    ->columnSpanFull()
                    ->visible(fn($get) => $get('status') === 'rejected'),
            ]);
    }

    // Calculates total leave days (inclusive) from start and end dates
    protected static function calculateDays($set, $get)
    {
        $start = $get('start_date');
        $end = $get('end_date');

        if ($start && $end) {
            $days = Carbon::parse($start)->diffInDays(Carbon::parse($end)) + 1;
            $set('days', $days);
        }
    }
}