<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ReconcileLineResource\Pages;
use App\Models\ReconcileLine;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReconcileLineResource extends Resource
{
    protected static ?string $model = ReconcileLine::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-badge';

    protected static ?string $navigationLabel = 'Reconcile';

    protected static ?string $modelLabel = 'Bank Reconciliation';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('bank_line')->label('Bank line')->required()->maxLength(180),
                Forms\Components\TextInput::make('book_line')->label('Book line')->required()->maxLength(180),
                Forms\Components\TextInput::make('amount')->label('Amount')->numeric(),
                Forms\Components\Toggle::make('cleared')->label('Cleared'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('bank_line')->label('Bank line')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('book_line')->label('Book line')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('cleared')->label('Cleared')->boolean(),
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
