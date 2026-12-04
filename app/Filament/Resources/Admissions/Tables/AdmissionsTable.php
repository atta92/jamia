<?php

namespace App\Filament\Resources\Admissions\Tables;

use App\Models\Admission;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AdmissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('photo')
                    ->label('تصویر')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('name')
                    ->label('نام')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('father_name')
                    ->label('ولدیت')
                    ->searchable(),
                TextColumn::make('department')
                    ->label('شعبہ')
                    ->formatStateUsing(fn (?string $state): string => Admission::departments()[$state] ?? (string) $state)
                    ->badge()
                    ->color(fn (?string $state): string => $state === Admission::DEPT_DARS_NIZAMI ? 'info' : 'success'),
                TextColumn::make('class_requested')
                    ->label('درجہ')
                    ->toggleable(),
                TextColumn::make('date_of_birth')
                    ->label('تاریخ پیدائش')
                    ->date('d M Y')
                    ->toggleable(),
                TextColumn::make('cnic')
                    ->label('شناختی کارڈ')
                    ->searchable()
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('phone')
                    ->label('رابطہ')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Admission::statuses()[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        Admission::STATUS_APPROVED => 'success',
                        Admission::STATUS_REJECTED => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('department')
                    ->label('شعبہ')
                    ->options(Admission::departments()),
                SelectFilter::make('status')
                    ->options(Admission::statuses()),
            ])
            ->recordActions([
                EditAction::make()->label('Review'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
