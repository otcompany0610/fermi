<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Enums\XmlType;
use App\Facades\DGIIClient;
use App\Models\Company;
use App\Models\Xml;
use App\Repositories\XmlRepository;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CertificationController extends Controller
{
    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function authSeed(Company $company)
    {
        $record = new Xml([
            'company_id' => $company->id,
            'type' => XmlType::generic,
        ]);

        $xmlContent = DGIIClient::getAuthSeedXML($record->company->dgii_env);

        app(XmlRepository::class)->storageXML($record, $xmlContent, 'semilla');

        $record->save();

        $record->dgiiResponse()->create([
            'response' => ['xml' => $xmlContent],
            'env' => $record->company->dgii_env,
            'status' => Status::state3,
            'date_received' => now(),
        ]);

        return response()->streamDownload(function () use ($xmlContent) {
            echo $xmlContent;
        }, 'semilla.xml', ['Content-Type' => 'application/xml']);
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function validateAuthSeed(Request $request, Company $company)
    {
        $record = new Xml([
            'company_id' => $company->id,
            'type' => XmlType::generic,
        ]);

        $file = $request->file('xml');

        $filename = $file->getClientOriginalName();

        app(XmlRepository::class)->storageXML($record, $file->getContent(), $filename);

        $record->save();

        $response = DGIIClient::sendAuthSeed($record->company->dgii_env, $record->signed_xml_path);

        $record->dgiiResponse()->create([
            'response' => $response,
            'env' => $record->company->dgii_env,
            'status' => Status::state3,
            'date_received' => now(),
        ]);

        return response()->json($response);
    }

    public function validateECF(Request $request, Company $company)
    {
        $record = new Xml([
            'company_id' => $company->id,
            'type' => XmlType::ecf,
        ]);

        $file = $request->file('xml');

        $filename = $file->getClientOriginalName();
        $xmlContent = $file->getContent();

        app(XmlRepository::class)->storageXML($record, $xmlContent, $filename);

        $record->saveQuietly();

        try {
            $token = $request->bearerToken();
            $response = DGIIClient::send($record->company->dgii_env, $token, $record->signed_xml_path);
            $status = 0;
        } catch (\Exception $exception) {
            $status = 1;
            $error = $exception->getMessage();
            $response = ['error' => $exception->getMessage()];
        }

        $record->dgiiResponse()->create([
            'response' => $response,
            'env' => $record->company->dgii_env,
            'status' => isset($response['error']) ? Status::state3 : Status::state6,
            'date_received' => now(),
        ]);

        /**
         * Return ACECF
         */
        $xmlObject = simplexml_load_string($xmlContent);

        $record = new Xml([
            'company_id' => $company->id,
            'type' => XmlType::acecf,
        ]);

        $xmlData = [
            'RNCEmisor' => (string) $xmlObject->Encabezado->Emisor->RNCEmisor,
            'RNCComprador' => (string) $xmlObject->Encabezado->Comprador->RNCComprador,
            'eNCF' => (string) $xmlObject?->Encabezado?->IdDoc?->eNCF,
            'MontoTotal' => (string) $xmlObject?->Encabezado?->Totales?->MontoTotal,
            'FechaEmision' => (string) $xmlObject?->Encabezado?->Emisor?->FechaEmision,
            'FechaHoraAprobacionComercial' => date('d-m-Y H:i:s'),
            'Estado' => $status,
        ];

        if (! empty($error)) {
            $xmlData['DetalleMotivoRechazo'] = $error;
        }

        $signedXml = app(XmlRepository::class)->signXML($record, $xmlData, xmlName: Str::random(10));

        $record->save();

        return response()->streamDownload(function () use ($signedXml) {
            echo $signedXml;
        }, $filename, ['Content-Type' => 'application/xml']);
    }

    public function validateARECF(Request $request, Company $company)
    {
        $record = new Xml([
            'company_id' => $company->id,
            'type' => XmlType::arecf,
        ]);

        $file = $request->file('xml');
        $xmlContent = $file->getContent();

        $filename = date('YmdHmi').'-'.$file->getClientOriginalName();
        $record->signed_xml_path = 'xmls/'.Str::uuid().'/'.$filename;
        \Storage::put($record->signed_xml_path, $xmlContent);

        $record->save();

        try {
            $token = $request->bearerToken();
            $response = DGIIClient::sendACECF($record->company->dgii_env, $token, $record->signed_xml_path);
        } catch (\Exception $exception) {
            $response = ['error' => $exception->getMessage()];
        }

        $record->dgiiResponse()->create([
            'response' => $response,
            'env' => $record->company->dgii_env,
            'status' => isset($response['error']) ? Status::state3 : Status::state6,
            'date_received' => now(),
        ]);

        return response()->noContent(200);
    }
}
