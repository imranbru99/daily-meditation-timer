<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ZazenSitResource\Pages;
use App\Models\ZazenSit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ZazenSitResource extends Resource
{
    protected static ?string $model = ZazenSit::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Sits';

    protected static ?string $modelLabel = 'Daily Meditation Timer';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('sit_label')->label('Sit')->required()->maxLength(180),
                Forms\Components\DatePicker::make('sat_on')->label('Date'),
                Forms\Components\TextInput::make('minutes')->label('Minutes')->numeric(),
                Forms\Components\TextInput::make('hall_name')->label('Hall')->required()->maxLength(180),
                Forms\Components\Toggle::make('stayed')->label('Stayed to the bell'),
                Forms\Components\Select::make('posture')->label('Posture')->options(['burmese' => 'Burmese', 'seiza' => 'Seiza', 'chair' => 'Chair', 'walking' => 'Walking'])->required(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sit_label')->label('Sit')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sat_on')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('minutes')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hall_name')->label('Hall')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('stayed')->label('Stayed to the bell')->boolean(),
                Tables\Columns\TextColumn::make('posture')->label('Posture')->badge()->searchable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
