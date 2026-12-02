<?php

namespace App\Filament\Books;

use App\Filament\Books\RetailReportGeneratorPartyResource\Pages;
use App\Models\RetailReportGeneratorParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RetailReportGeneratorPartyResource extends Resource
{
    protected static ?string $model = RetailReportGeneratorParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Retail Report Generator';

    protected static ?string $modelLabel = 'Accounts · Retail Report Generator';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('shopper_name')->label('Shopper')->required()->maxLength(180),
                Forms\Components\TextInput::make('loyalty_code')->label('Loyalty code')->required()->maxLength(180),
                Forms\Components\TextInput::make('visit_count')->label('Visits')->numeric(),
                Forms\Components\DatePicker::make('last_visit_on')->label('Last visit'),
                Forms\Components\Toggle::make('opted_in')->label('Opted in'),
                Forms\Components\TextInput::make('phone_no')->label('Phone')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('shopper_name')->label('Shopper')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('loyalty_code')->label('Loyalty code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('visit_count')->label('Visits')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('last_visit_on')->label('Last visit')->date()->sortable(),
                Tables\Columns\IconColumn::make('opted_in')->label('Opted in')->boolean(),
                Tables\Columns\TextColumn::make('phone_no')->label('Phone')->searchable()->sortable(),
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
