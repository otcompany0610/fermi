<?php

namespace App\Services;

use App\Enums\XmlType;
use App\Models\DgiiToken;
use App\Models\Xml;
use App\Repositories\XmlRepository;
use DGII\API\DGIIClient;
use DGII\API\Env;
use DGII\API\Status;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Str;
use Throwable;

class DGIIAuthService
{
    public function __construct(protected XmlRepository $xmlRepository)
    {
    }

    public function createAccessToken(array $response, string $companyId): string
    {
        DgiiToken::create([
            'token' => $response['token'],
            //            'expires_at' => $response['expira'],
            'expires_at' => now()->addMinutes(30),
            'issue_date' => $response['expedido'],
            'company_id' => $companyId,
        ]);

        return $response['token'];
    }

    /**
     * @throws Throwable
     */
    public function refreshAccessToken(Env $env, string $companyId): string
    {
        $xml = new Xml([
            'company_id' => $companyId,
            'type' => XmlType::generic,
        ]);

        $xmlContent = DGIIClient::getAuthSeedXML($env);
        $filename = Str::random(10) . '.xml';
        $this->xmlRepository->signXML($xml, xmlContent: $xmlContent, xmlName: $filename);

        $xml->save();

        try {
            $response = DGIIClient::sendAuthSeed($env, $xml?->signed_xml_path);

            $xml->dgiiResponse()->createQuietly([
                'response' => $response,
                'env' => $env,
                'status' => Status::state3,
                'date_received' => now(),
            ]);

            return $this->createAccessToken($response, $companyId);
        } catch (RequestException $exception) {
            $xml->dgiiResponse()->createQuietly([
                'response' => [
                    'error' => $exception->getMessage(),
                    'response_code' => $exception->getCode(),
                    'body' => $exception->response->body(),
                    'response' => $exception->response->json(),
                ],
                'status' => Status::state5,
                'env' => $env,
            ]);

            throw $exception;
        }
    }

    /**
     * @throws Throwable
     */
    public function getAccessToken(Env $env, string $companyId): string
    {
        $token = DgiiToken::where('expires_at', '>=', now())
            ->where('company_id', $companyId)
            ->value('token');

        if (!$token) {
            $token = $this->refreshAccessToken($env, $companyId);
        }

        return $token;
    }
}
