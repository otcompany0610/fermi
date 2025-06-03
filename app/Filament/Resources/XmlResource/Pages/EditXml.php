<?php

namespace App\Filament\Resources\XmlResource\Pages;

use App\Enums\XmlType;
use App\Filament\Resources\XmlResource;
use App\Models\Xml;
use App\Repositories\XmlRepository;
use DOMXPath;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;
use Throwable;

class EditXml extends EditRecord
{
    protected static string $resource = XmlResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\Action::make('download_xml')
                ->color('gray')
                ->icon('heroicon-m-document-arrow-down')
                ->label(__('Download :name', ['name' => __('XML')]))
                ->url(fn ($record): string => route('filament.company.resources.xmls.download', [
                    'tenant' => $record->company_id,
                    'id' => $record->id,
                ]))
                ->openUrlInNewTab(),
            Actions\Action::make('download_source_xml')
                ->color('gray')
                ->icon('heroicon-m-document-arrow-down')
                ->label(__('Download :name', ['name' => __('XML').' '.__('Source')]))
                ->visible(fn ($record) => $record->integral_signed_xml_path)
                ->url(fn ($record): string => route('filament.company.resources.xmls.download-source', [
                    'tenant' => $record->company_id,
                    'id' => $record->id,
                ]))
                ->openUrlInNewTab(),
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('type')
                    ->options(XmlType::class),
                MarkdownEditor::make('signed_xml')
                    ->columnSpanFull()
                    ->hiddenLabel()
                    ->dehydrated(false)
                    ->lazy()
                    ->afterStateHydrated(function (Set $set, Xml $record) {
                        $xmlPath = $record?->integral_signed_xml_path ?? $record?->signed_xml_path;

                        if (! $xmlPath || ! Storage::exists($xmlPath)) {
                            return;
                        }

                        $xml = simplexml_load_string(Storage::get($xmlPath));
                        $dom = dom_import_simplexml($xml)->ownerDocument;
                        $xpath = new DOMXPath($dom);
                        $xpath->registerNamespace('ds', 'http://www.w3.org/2000/09/xmldsig#');

                        foreach ($xpath->query('//ds:Signature') as $signatureNode) {
                            $signatureNode->parentNode->removeChild($signatureNode);
                        }

                        $set('signed_xml', $dom->saveXML());
                    }),
            ]);
    }

    /**
     * @throws Throwable
     */
    protected function beforeSave(): void
    {
        app(XmlRepository::class)->signXML($this->record, $this->data['signed_xml']);
    }
}
