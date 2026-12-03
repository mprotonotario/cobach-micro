<?php

namespace App\Filament\Resources\PeriodSubjectAssignments;

use App\Filament\Resources\PeriodSubjectAssignments\Pages\CreatePeriodSubjectAssignment;
use App\Filament\Resources\PeriodSubjectAssignments\Pages\EditPeriodSubjectAssignment;
use App\Filament\Resources\PeriodSubjectAssignments\Pages\ListPeriodSubjectAssignments;
use App\Filament\Resources\PeriodSubjectAssignments\Schemas\PeriodSubjectAssignmentForm;
use App\Filament\Resources\PeriodSubjectAssignments\Tables\PeriodSubjectAssignmentsTable;
use App\Models\PeriodSubjectAssignment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PeriodSubjectAssignmentResource extends Resource
{
    protected static ?string $model = PeriodSubjectAssignment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $modelLabel = 'Carga Académica';

    protected static ?string $pluralModelLabel = 'Carga Académica';

    protected static ?string $navigationLabel = 'Carga Académica';

    protected static string|UnitEnum|null $navigationGroup = 'Horarios Escolares';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return PeriodSubjectAssignmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PeriodSubjectAssignmentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPeriodSubjectAssignments::route('/'),
            'create' => CreatePeriodSubjectAssignment::route('/create'),
            'edit' => EditPeriodSubjectAssignment::route('/{record}/edit'),
        ];
    }
}
