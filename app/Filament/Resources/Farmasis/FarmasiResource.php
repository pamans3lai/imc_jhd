<?php

namespace App\Filament\Resources\Farmasis;

use App\Filament\Resources\Farmasis\Schemas\FarmasiForm;
use App\Filament\Resources\Farmasis\Schemas\FarmasiInfolist;
use App\Filament\Resources\Farmasis\Tables\FarmasisTable;
use App\Filament\Resources\Farmasis\Pages\ManageFarmasis;
use App\Models\Farmasi;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Resources\ResourceConfiguration;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
/**
 * @extends Resource<Model,ResourceConfiguration>
 */
class FarmasiResource extends Resource
{
    protected static ?string $model = Farmasi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama_obat';

    protected static ?string $navigationLabel = 'Farmasi';

    protected static ?string $modelLabel = 'farmasi';

    protected static string|\UnitEnum|null $navigationGroup = 'Master Data';

    public static function form(Schema $schema): Schema
    {
        return FarmasiForm::configure($schema);
 //       return $schema
//            ->components([
//                TextInput::make('farmasi')
//                    ->required()
//                    ->maxLength(255),
//            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FarmasiInfolist::configure($schema);
       // return $schema
       //     ->components([
       //         TextEntry::make('created_at')
       //             ->dateTime()
       //             ->placeholder('-'),
       //         TextEntry::make('updated_at')
       //             ->dateTime()
       //             ->placeholder('-'),
       //     ]);
    }

    public static function table(Table $table): Table
    {
        return FarmasisTable::configure($table);

        //return $table
        //    ->recordTitleAttribute('farmasi')
        //    ->columns([
        //        TextColumn::make('created_at')
        //            ->dateTime()
        //            ->sortable()
        //            ->toggleable(isToggledHiddenByDefault: true),
        //        TextColumn::make('updated_at')
        //            ->dateTime()
        //            ->sortable()
        //            ->toggleable(isToggledHiddenByDefault: true),
        //    ])
        //    ->filters([
        //        //
        //    ])
        //    ->recordActions([
        //        ViewAction::make(),
        //        EditAction::make(),
        //        DeleteAction::make(),
        //    ])
        //    ->toolbarActions([
        //        BulkActionGroup::make([
        //            DeleteBulkAction::make(),
        //        ]),
        //    ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageFarmasis::route('/'),
        ];
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\BatchRelationManager::class,
            RelationManagers\MutasiRelationManager::class,
        ];
    }

    protected static ?string $pluralModeLabel = 'Data Farmasi';
}
