<?php

namespace App\Filament\Resources\Admissions\Schemas;

use App\Models\Admission;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AdmissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Applicant')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->label('نام')->required()->maxLength(120),
                        TextInput::make('father_name')->label('ولدیت')->required()->maxLength(120),
                        DatePicker::make('date_of_birth')->label('تاریخ پیدائش')->required(),
                        TextInput::make('cnic')->label('شناختی کارڈ نمبر')->numeric()->length(13),
                        TextInput::make('phone')->label('رابطہ نمبر')->maxLength(40),
                        TextInput::make('education')->label('تعلیم')->required()->maxLength(255),
                        Textarea::make('address')->label('پتہ')->rows(3)->required()->columnSpanFull(),
                        Select::make('department')->label('شعبہ')->options(Admission::departments())->required(),
                        TextInput::make('class_requested')->label('درجہ مطلوب داخلہ')->required()->maxLength(120),                        FileUpload::make('photo')
                            ->label('تصویر')
                            ->image()
                            ->disk('public')
                            ->directory('admissions')
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),
                    ]),
                Section::make('Review')
                    ->columns(2)
                    ->schema([
                        Select::make('status')
                            ->label('Status')
                            ->options(Admission::statuses())
                            ->required(),
                        Textarea::make('admin_notes')
                            ->label('Notes')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
