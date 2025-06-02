<?php

namespace App\Http\Controllers;

use App\Enums\XmlType;
use App\Models\Xml;
use App\Repositories\XmlRepository;
use App\Services\XmlService;
use DGII\API\DGIIClient;
use DGII\API\Status;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

class CertificationController extends Controller
{
    public function __construct(protected XmlRepository $xmlRepository, protected XmlService $xmlService)
    {
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     * @throws Throwable
     */
    public function authSeed(string $tenant)
    {
        $xml = new Xml([
            'company_id' => $tenant,
            'type' => XmlType::generic,
        ]);

        $xmlContent = DGIIClient::getAuthSeedXML($xml->company->dgii_env);
        $filename = 'semilla.xml';
        $xml->signed_xml_path = 'xmls/' . Str::uuid() . '/' . $filename;
        \Storage::put($xml->signed_xml_path, $xmlContent);

        $xml->saveQuietly();

        $xml->dgiiResponse()->create([
            'response' => ['xml' => $xmlContent],
            'env' => $xml->company->dgii_env,
            'status' => Status::state3,
            'date_received' => now(),
        ]);

        return response()->streamDownload(function () use ($xmlContent) {
            echo $xmlContent;
        }, $filename, ['Content-Type' => 'application/xml']);
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function validateAuthSeed(Request $request, string $tenant)
    {
        $xml = new Xml([
            'company_id' => $tenant,
            'type' => XmlType::generic,
        ]);

        $file = $request->file('xml');

        $filename = $file->getClientOriginalName();
        $xml->signed_xml_path = 'xmls/' . Str::uuid() . '/' . $filename;
        \Storage::put($xml->signed_xml_path, $file->getContent());

        $xml->saveQuietly();

        $response = DGIIClient::sendAuthSeed($xml->company->dgii_env, $xml->signed_xml_path);

        $xml->dgiiResponse()->create([
            'response' => $response,
            'env' => $xml->company->dgii_env,
            'status' => Status::state3,
            'date_received' => now(),
        ]);

        return response()->json($response);
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     * @throws Throwable
     */
    public function validateECF(Request $request, string $tenant)
    {
        $xml = new Xml([
            'company_id' => $tenant,
            'type' => XmlType::ecf,
        ]);

        $file = $request->file('xml');

        $filename = $file->getClientOriginalName();
        $xmlContent = $file->getContent();
        $xml->signed_xml_path = 'xmls/' . Str::uuid() . '/' . $filename;
        \Storage::put($xml->signed_xml_path, $xmlContent);

        $xml->saveQuietly();

        try {
            $token = $request->bearerToken();
            $response = DGIIClient::send($xml->company->dgii_env, $token, $xml->signed_xml_path);

            $xml->dgiiResponse()->create([
                'response' => $response,
                'env' => $xml->company->dgii_env,
                'status' => Status::state3,
                'date_received' => now(),
            ]);

            $status = 0;
        } catch (\Exception $exception) {
            $status = 1;
            $error = $exception->getMessage();
        }

        /**
         * Return ACECF
         */
        $xmlObject = simplexml_load_string($xmlContent);

        $record = new Xml([
            'company_id' => $tenant,
            'type' => XmlType::arecf,
        ]);

        $xmlData = [
            'RNCEmisor' => (string)$xmlObject->Encabezado->Emisor->RNCEmisor,
            'RNCComprador' => (string)$xmlObject->Encabezado->Comprador->RNCComprador,
            'eNCF' => (string)$xmlObject?->Encabezado?->IdDoc?->eNCF,
            'Estado' => $status,
        ];

        if(!empty($error)) {
            $xmlData['DetalleMotivoRechazo'] = $error;
        }

        $xmlContent = $this->xmlService->generateDGIIXML($record->type, $xmlData);
        $signedXML = $this->xmlRepository->signXML($record, $xmlContent, Str::random(10));

        $record->saveQuietly();

        return response()->streamDownload(function () use ($signedXML) {
            echo $signedXML;
        }, $filename, ['Content-Type' => 'application/xml']);
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function validateARECF(Request $request, string $tenant)
    {
        $xml = new Xml([
            'company_id' => $tenant,
            'type' => XmlType::acecf,
        ]);

        $file = $request->file('xml');
        $xmlContent = $file->getContent();

        $filename = date('YmdHmi') . '-' . $file->getClientOriginalName();
        $xml->signed_xml_path = 'xmls/' . Str::uuid() . '/' . $filename;
        \Storage::put($xml->signed_xml_path, $xmlContent);

        $xml->saveQuietly();

        try {
            $token = $request->bearerToken();
            $response = DGIIClient::sendACECF($xml->company->dgii_env, $token, $xml->signed_xml_path);

            $xml->dgiiResponse()->create([
                'response' => $response,
                'env' => $xml->company->dgii_env,
                'status' => Status::state3,
                'date_received' => now(),
            ]);
        } catch (\Exception $exception) {

        }

        return response()->noContent(200);
    }
}
