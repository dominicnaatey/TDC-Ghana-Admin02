<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectContactInfoResource\Pages;
use App\Filament\Resources\ProjectContactInfoResource\RelationManagers;
use App\Models\ProjectContactInfo;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProjectContactInfoResource extends Resource
{
    protected static ?string $model = ProjectContactInfo::class;

    protected static ?string $navigationIcon = 'heroicon-o-phone';
    
    protected static ?string $navigationGroup = 'Projects';
    
    protected static ?string $navigationLabel = 'Contact Info';
    
    protected static ?int $navigationSort = 2;

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('General Contact Information')
                    ->schema([
                        Forms\Components\TextInput::make('whatsapp')
                            ->label('WhatsApp Number')
                            ->tel(),
                        Forms\Components\TextInput::make('telephone')
                            ->label('Phone Number')
                            ->tel(),
                        Forms\Components\TagsInput::make('mobile_numbers')
                            ->label('Additional Phone Numbers')
                            ->placeholder('Add number'),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('whatsapp')
                    ->label('WhatsApp')
                    ->searchable(),
                Tables\Columns\TextColumn::make('telephone')
                    ->label('Phone Number')
                    ->searchable(),
                Tables\Columns\TextColumn::make('mobile_numbers')
                    ->label('Additional Numbers')
                    ->listWithLineBreaks()
                    ->limitList(3),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListProjectContactInfos::route('/'),
            'create' => Pages\CreateProjectContactInfo::route('/create'),
            'edit' => Pages\EditProjectContactInfo::route('/{record}/edit'),
        ];
    }
}
