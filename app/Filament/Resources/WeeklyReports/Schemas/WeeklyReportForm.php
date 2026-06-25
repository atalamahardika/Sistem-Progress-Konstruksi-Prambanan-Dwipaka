<?php

namespace App\Filament\Resources\WeeklyReports\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class WeeklyReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('project_id')
                    ->required()
                    ->numeric(),
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('week_number')
                    ->required()
                    ->numeric(),
                DatePicker::make('start_date')
                    ->required(),
                DatePicker::make('end_date')
                    ->required(),
                TextInput::make('video_url')
                    ->url(),
                Select::make('status')
                    ->options([
                        'Draft' => 'Draft',
                        'Pending PM' => 'Pending PM',
                        'Revisi PM' => 'Revisi PM',
                        'Approved' => 'Approved',
                    ])
                    ->default('Draft')
                    ->required(),
                Textarea::make('pm_notes')
                    ->columnSpanFull(),
            ]);
    }
}
