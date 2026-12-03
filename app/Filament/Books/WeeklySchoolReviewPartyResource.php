<?php

namespace App\Filament\Books;

use App\Filament\Books\WeeklySchoolReviewPartyResource\Pages;
use App\Models\WeeklySchoolReviewParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WeeklySchoolReviewPartyResource extends Resource
{
    protected static ?string $model = WeeklySchoolReviewParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Weekly School Review';

    protected static ?string $modelLabel = 'Accounts · Weekly School Review';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('learner_name')->label('Learner')->required()->maxLength(180),
                Forms\Components\TextInput::make('guardian_name')->label('Guardian')->required()->maxLength(180),
                Forms\Components\TextInput::make('attendance_pct')->label('Attendance')->numeric(),
                Forms\Components\Toggle::make('active_student')->label('Active'),
                Forms\Components\TextInput::make('account_name')->label('Account')->required()->maxLength(180),
                Forms\Components\TextInput::make('balance_due')->label('Balance')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('learner_name')->label('Learner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('guardian_name')->label('Guardian')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('attendance_pct')->label('Attendance')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('active_student')->label('Active')->boolean(),
                Tables\Columns\TextColumn::make('account_name')->label('Account')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('balance_due')->label('Balance')->searchable()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
