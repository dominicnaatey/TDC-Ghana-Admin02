<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Filament\Resources\ProjectResource\RelationManagers;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Basic Information')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Title')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', \Illuminate\Support\Str::slug($state)) : null),
                                Forms\Components\TextInput::make('slug')
                                    ->required()
                                    ->unique(Project::class, 'slug', ignoreRecord: true),
                                Forms\Components\Select::make('status')
                                    ->options([
                                        'planning' => 'Planning',
                                        'ongoing' => 'Ongoing',
                                        'completed' => 'Completed',
                                    ])
                                    ->required()
                                    ->default('planning'),
                                Forms\Components\Select::make('project_type')
                                    ->options([
                                        'Infrastructure' => 'Infrastructure',
                                        'Housing' => 'Housing',
                                        'Community' => 'Community',
                                        'Industrial' => 'Industrial',
                                        'Energy' => 'Energy',
                                        'Utilities' => 'Utilities',
                                        'Hospitality' => 'Hospitality',
                                    ]),
                                Forms\Components\TextInput::make('category')
                                    ->label('Category (e.g., Airbnb / Short-Stay)'),
                                Forms\Components\Toggle::make('is_featured')
                                    ->label('Featured')
                                    ->default(false),
                                Forms\Components\Toggle::make('is_published')
                                    ->label('Published')
                                    ->default(false),
                            ])->columns(2),

                        Forms\Components\Section::make('Project Description')
                            ->schema([
                                Forms\Components\RichEditor::make('description')
                                    ->label('Description')
                                    ->columnSpanFull()
                                    ->fileAttachmentsDisk('public')
                                    ->fileAttachmentsDirectory('project-description')
                                    ->fileAttachmentsVisibility('public'),
                            ]),

                        Forms\Components\Section::make('Location & Dates')
                            ->schema([
                                Forms\Components\TextInput::make('location'),
                                Forms\Components\TextInput::make('landmark')
                                    ->placeholder('e.g., Opposite TDC Head Office'),
                                Forms\Components\DatePicker::make('start_date'),
                                Forms\Components\DatePicker::make('end_date')
                                    ->label('Completion Date'),
                            ])->columns(2),

                        Forms\Components\Section::make('Financials & Metrics')
                            ->schema([
                                Forms\Components\TextInput::make('budget')
                                    ->numeric()
                                    ->prefix('GHS'),
                                Forms\Components\TextInput::make('beneficiaries')
                                    ->numeric(),
                            ])->columns(2),
                        
                        Forms\Components\Section::make('Media')
                            ->schema([
                                Forms\Components\FileUpload::make('cover_image_path')
                                    ->label('Featured Image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('projects')
                                    ->columnSpanFull(),
                                Forms\Components\FileUpload::make('image_gallery')
                                    ->label('Image Collection')
                                    ->image()
                                    ->multiple()
                                    ->reorderable()
                                    ->disk('public')
                                    ->directory('projects/gallery')
                                    ->columnSpanFull(),
                            ]),

                        Forms\Components\Section::make('Features & Facilities')
                            ->schema([
                                Forms\Components\TagsInput::make('facilities')
                                    ->placeholder('Add facility'),
                                Forms\Components\TagsInput::make('features')
                                    ->placeholder('Add feature'),
                                Forms\Components\TagsInput::make('key_features')
                                    ->placeholder('Add key feature'),
                                Forms\Components\Textarea::make('highlights')
                                    ->rows(3),
                            ])->columns(2),

                        Forms\Components\Section::make('Complex Details')
                            ->schema([
                                Forms\Components\Repeater::make('apartment_types')
                                    ->schema([
                                        Forms\Components\TextInput::make('type')->label('Type (e.g., 1 Bedroom)'),
                                        Forms\Components\TextInput::make('floor_area')->label('Floor Area (sqm)')->numeric(),
                                    ])
                                    ->columns(2)
                                    ->label('Apartment Types (for Housing projects)'),
                                
                                Forms\Components\Fieldset::make('Payment Details')
                                    ->schema([
                                        Forms\Components\TextInput::make('payment_details.bank')->label('Bank'),
                                        Forms\Components\TextInput::make('payment_details.account_number')->label('Account Number'),
                                        Forms\Components\TextInput::make('payment_details.currency')->label('Currency'),
                                    ])->columns(3),

                                Forms\Components\Fieldset::make('Phasing')
                                    ->schema([
                                        Forms\Components\Textarea::make('phasing.phase_1')->label('Phase 1'),
                                        Forms\Components\Textarea::make('phasing.phase_2')->label('Phase 2'),
                                    ])->columns(2),
                                
                                Forms\Components\Fieldset::make('Announcements')
                                    ->schema([
                                        Forms\Components\Textarea::make('announcements.announcement')->label('Announcement'),
                                        Forms\Components\Textarea::make('announcements.note')->label('Note'),
                                    ])->columns(2),
                            ]),
                    ])->columnSpan(['lg' => 3]),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->width('450px'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'planning' => 'gray',
                        'ongoing' => 'warning',
                        'completed' => 'success',
                    }),
                Tables\Columns\TextColumn::make('project_type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('start_date')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('end_date')
                    ->label('Completion Date')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('is_published')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Quick Edit')
                    ->form([
                        Forms\Components\Select::make('status')
                            ->options([
                                'planning' => 'Planning',
                                'ongoing' => 'Ongoing',
                                'completed' => 'Completed',
                            ])
                            ->required(),
                        Forms\Components\Select::make('project_type')
                            ->options([
                                'Infrastructure' => 'Infrastructure',
                                'Housing' => 'Housing',
                                'Community' => 'Community',
                                'Industrial' => 'Industrial',
                                'Energy' => 'Energy',
                                'Utilities' => 'Utilities',
                                'Hospitality' => 'Hospitality',
                            ])
                            ->searchable(),
                        Forms\Components\Toggle::make('is_published')
                            ->label('Published'),
                        Forms\Components\Toggle::make('is_featured')
                            ->label('Featured'),
                    ]),
                Tables\Actions\Action::make('full_edit')
                    ->label('Full Edit')
                    ->icon('heroicon-m-pencil')
                    ->url(fn (Project $record): string => Pages\EditProject::getUrl(['record' => $record])),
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
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
