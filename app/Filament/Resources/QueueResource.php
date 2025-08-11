<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QueueResource\Pages;
use App\Filament\Resources\QueueResource\RelationManagers;
use App\Models\Queue;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class QueueResource extends Resource
{
    protected static ?string $model = Queue::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('number')
                    ->label('Queue Number')
                    ->disabled()
                    ->dehydrated(), // still sends to backend

                Forms\Components\Select::make('service_id')
                    ->label('Service')
                    ->relationship('service', 'name')
                    ->searchable()
                    ->required(),

                Forms\Components\Select::make('status')
                    ->options([
                        'waiting' => 'Waiting',
                        'called' => 'Called',
                        'skipped' => 'Skipped',
                        'done' => 'Done',
                    ])
                    ->default('waiting')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('number')->label('Queue Number'),
                Tables\Columns\TextColumn::make('service.name')->label('Service'),
                Tables\Columns\SelectColumn::make('status')
                    ->label('Status')
                    ->options([
                        'waiting' => 'Waiting',
                        'called' => 'Called',
                        'canceled' => 'Skipped',
                        'completed' => 'Done',
                    ])
                    ->selectablePlaceholder(false),
                    // ->badge()
                    
                Tables\Columns\TextColumn::make('counter.name')->label('Counter')->placeholder('-'),
                Tables\Columns\TextColumn::make('called_at')->dateTime()->since()->sortable()->placeholder('-'),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQueues::route('/'),
            'create' => Pages\CreateQueue::route('/create'),
            'edit' => Pages\EditQueue::route('/{record}/edit'),
        ];
    }
}
