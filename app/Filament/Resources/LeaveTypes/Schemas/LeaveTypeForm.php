<?php

namespace App\Filament\Resources\LeaveTypes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;

class LeaveTypeForm
{
    // Configures the form schema for leave type creation/editing
    public static function configure(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Leave Details')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->required(),
                        TextInput::make('days_per_year')->required()->numeric(),
                        Toggle::make('is_paid')->required(),
                    ])
            ]);
    }
}