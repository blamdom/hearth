<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Admin\Resources;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Paymenter\Extensions\Others\HearthBlocks\Admin\BlockForm;
use Paymenter\Extensions\Others\HearthBlocks\Blocks\BlockRegistry;
use Paymenter\Extensions\Others\HearthBlocks\Admin\Resources\HearthPageResource\Pages\CreatePage;
use Paymenter\Extensions\Others\HearthBlocks\Admin\Resources\HearthPageResource\Pages\EditPage;
use Paymenter\Extensions\Others\HearthBlocks\Admin\Resources\HearthPageResource\Pages\ListPages;
use Paymenter\Extensions\Others\HearthBlocks\Models\HearthPage;

class HearthPageResource extends Resource
{
    protected static ?string $model = HearthPage::class;

    protected static string|\BackedEnum|null $navigationIcon = 'ri-file-text-line';

    protected static string|\BackedEnum|null $activeNavigationIcon = 'ri-file-text-fill';

    protected static string|\UnitEnum|null $navigationGroup = 'Administration';

    protected static ?string $navigationLabel = 'HearthBlocks Pages';

    protected static ?string $modelLabel = 'HearthBlocks page';

    protected static ?string $pluralModelLabel = 'HearthBlocks pages';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                        if (($get('slug') ?? '') !== Str::slug($old)) {
                            return;
                        }

                        $set('slug', Str::slug($state));
                    })
                    ->placeholder('Enter the title of the page'),
                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(255)
                    ->alphaDash()
                    ->unique(ignoreRecord: true)
                    ->placeholder('enter-the-page-slug'),
                Textarea::make('description')
                    ->label('Description')
                    ->maxLength(500)
                    ->rows(2)
                    ->columnSpanFull()
                    ->placeholder('Optional intro text shown above the blocks'),
                Toggle::make('published')
                    ->label('Published')
                    ->default(false)
                    ->helperText('Unpublished pages return 404 and stay out of the navigation.'),
                TextInput::make('sort')
                    ->label('Sort')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->helperText('Order of this page inside the Pages navigation menu.'),
                Repeater::make('blocks')
                    ->label('Blocks')
                    ->helperText('Add, edit, reorder and remove page sections. Each block type shows its own fields.')
                    ->schema(BlockForm::schema())
                    ->itemLabel(fn (array $state) => collect(BlockRegistry::all())
                        ->map(fn ($blockType) => $blockType->label())
                        ->get($state['type'] ?? '', 'Block'))
                    ->reorderable()
                    ->collapsible()
                    ->cloneable()
                    ->default([])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('blocks_count')
                    ->label('Blocks')
                    ->sortable(),
                Tables\Columns\IconColumn::make('published')
                    ->label('Published')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sort')
                    ->sortable()
                    ->toggleable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withCount('blocks');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPages::route('/'),
            'create' => CreatePage::route('/create'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }
}