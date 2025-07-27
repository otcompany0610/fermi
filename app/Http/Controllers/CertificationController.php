<?php

namespace App\Http\Controllers;

use App\DTOs\CommercialApproval;
use App\Enums\Api\DGIIEnv;
use App\Gateways\DGIIGateway;
use App\Services\SaveCommercialApprovalXmlService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CertificationController extends Controller
{
    public function authSeed(string $tenant)
    {
        $xmlContent = app(DGIIGateway::class)->getAuthSeedXML(DGIIEnv::certecf->name);

        return response()->streamDownload(function () use ($xmlContent) {
            echo $xmlContent;
        }, now()->timestamp.'.xml', ['Content-Type' => 'application/xml']);
    }

    public function validateAuthSeed(Request $request, string $tenant)
    {
        $file = $request->file('xml');
        $path = $file->storeAs('xmls/'.Str::uuid(), $file->getClientOriginalName());

        $response = app(DGIIGateway::class)->sendAuthSeed(DGIIEnv::certecf->name, $path);

        return response()->json($response);
    }

    public function validateECF(Request $request, string $tenant)
    {
        $file = $request->file('xml');
        $filename = $file->getClientOriginalName();
        $xmlContent = $file->getContent();
        $path = $file->storeAs('companies/'.$tenant.'/xmls/'.Str::uuid(), $file->getClientOriginalName());

        $error = null;
        $status = null;

        try {
            $token = $request->bearerToken();
            $response = app(DGIIGateway::class)->send(DGIIEnv::certecf->name, $token, $path);

            $status = 0;
        } catch (\Exception $exception) {
            $status = 1;
            $error = $exception->getMessage();
        }

        $document = new CommercialApproval;
        $xmlObject = simplexml_load_string($xmlContent);

        $document->senderIdentification = (string) $xmlObject->Encabezado->Emisor->RNCEmisor;
        $document->receiverIdentification = (string) $xmlObject->Encabezado->Comprador->RNCComprador;
        $document->sequenceNumber = (string) $xmlObject?->Encabezado?->IdDoc?->eNCF;
        $document->totalAmount = (string) $xmlObject?->Encabezado?->Totales?->MontoTotal;
        $document->issueDate = (string) $xmlObject?->Encabezado?->Emisor?->FechaEmision;
        $document->status = $status;
        $document->rejectionReasonDetail = $error;

        $signedXml = app(SaveCommercialApprovalXmlService::class)->execute($tenant, $document);

        return response()->streamDownload(function () use ($signedXml) {
            echo $signedXml;
        }, $filename, ['Content-Type' => 'application/xml']);
    }

    public function validateARECF(Request $request, string $tenant)
    {
        $file = $request->file('xml');
        $filename = $file->getClientOriginalName();
        $xmlContent = $file->getContent();
        $path = $file->storeAs('companies/'.$tenant.'/xmls/'.Str::uuid(), $file->getClientOriginalName());

        try {
            $token = $request->bearerToken();
            $response = app(DGIIGateway::class)->sendACECF(DGIIEnv::certecf->name, $token, $path);
        } catch (\Exception $exception) {

        }

        return response()->noContent(200);
    }
}
