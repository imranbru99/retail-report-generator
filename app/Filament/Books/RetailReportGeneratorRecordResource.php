<?php

namespace App\Filament\Books;

use App\Filament\Books\RetailReportGeneratorRecordResource\Pages;
use App\Models\RetailReportGeneratorRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RetailReportGeneratorRecordResource extends Resource
{
    protected static ?string $model = RetailReportGeneratorRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Retail Report Generator';

    protected static ?string $modelLabel = 'Retail Report Generator';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('counter_name')->label('Counter')->required()->maxLength(180),
                Forms\Components\TextInput::make('sku_code')->label('SKU')->required()->maxLength(180),
                Forms\Components\TextInput::make('aisle_code')->label('Aisle')->required()->maxLength(180),
                Forms\Components\Toggle::make('taxable_item')->label('Taxable'),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('counter_name')->label('Counter')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sku_code')->label('SKU')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('aisle_code')->label('Aisle')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('taxable_item')->label('Taxable')->boolean(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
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
