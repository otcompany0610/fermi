<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CertResource\Pages;
use App\Models\Company\Cert;
use App\Services\SignManagerService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class CertResource extends Resource
{
    protected static ?string $model = Cert::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $tenantOwnershipRelationshipName = 'company';

    public static function getModelLabel(): string
    {
        return __('Cert');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Certs');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('cert_path')
                    ->required()
                    ->acceptedFileTypes(['application/x-pkcs12'])
                    ->visibility('private')
                    ->label(__('Cert'))
                    ->disk('local')
                    ->directory(function () {
                        return 'certs';
                    })
                    ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file) {
                        return (string) str($file->getClientOriginalName())->prepend(date('YmdHis').'-');
                    })
                    ->visibleOn('create'),
                Forms\Components\TextInput::make('password')
                    ->password()
                    ->required()
                    ->translateLabel()
                    ->revealable()
                    ->rules([
                        function (Get $get) {
                            return static function (string $attribute, $value, \Closure $fail) use ($get) {
                                $files = $get('cert_path');
                                $cert = reset($files)->get();
                                if (! app(SignManagerService::class)->verifyP12($cert, $value)) {
                                    $fail(__('validation.current_password'));
                                }
                            };
                        },
                    ])
                    ->visibleOn('create'),
                Forms\Components\DatePicker::make('due_date')
                    ->required()
                    ->translateLabel(),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->translateLabel(),
                Tables\Columns\TextColumn::make('due_date')
                    ->date()
                    ->sortable()
                    ->translateLabel(),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ForceDeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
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
            'index' => Pages\ListCerts::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
