<?php

namespace App\Repositories;

use App\Enums\XmlType;
use App\Models\Xml;
use App\Services\SignerService;
use App\Services\XmlService;
use Exception;
use Http\Discovery\Exception\NotFoundException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Throwable;

class XmlRepository
{
    public function __construct(protected XmlService $service, protected SignerService $signerService)
    {
    }

    /**
     * @throws Exception
     * @throws Throwable
     */
    public function signXML(Xml|Model $record, string $xmlContent, ?string $filename = null, ?array $xmlData = []): string
    {
        if (!$filename) {
            $filename = $this->service->getNameFromDGIIXML($xmlContent) . '.xml';
        }

        $cert = $record->company?->cert;

        if ($cert?->due_date < now()) {
            throw new NotFoundException(__('Expired certificate'));
        }

        $signedXml = $this->signerService->signXML($cert, $xmlContent);

        $record->signed_xml_path = 'xmls/' . Str::uuid() . '/' . $filename;
        $record->cert_id = $cert->id;
        $record->sequence_number = $this->service->getSequenceNumberFromDGIIXML($xmlContent);
        $record->security_code = $this->service->getSecurityCodeFromSignedDGIIXML($signedXml);
        $record->signature_date = $this->service->getSignatureDateFromSignedDGIIXML($signedXml);

        \Storage::put($record->signed_xml_path, $signedXml);

        if ($this->service->validateDGIIXMLRFCE($xmlContent) && $xmlData) {
            $record->integral_signed_xml_path = $record->signed_xml_path;
            $record->type = XmlType::rfce;

            $newXmlContent = $this->service->createRFCEXMLFromDGIIData($xmlData, $record->security_code);
            $signedXml = $this->signerService->signXML($cert, $newXmlContent);
        }

        return $signedXml;
    }

    public function validateSequenceNumber(string $sequenceNumber, string $companyId): bool
    {
        return Xml::where('sequence_number', $sequenceNumber)
            ->where('company_id', $companyId)
            ->whereHas('dgiiResponses', function (Builder $query) {
                $query->where('sequence_consumed', true);
            })
            ->exists();
    }
}
