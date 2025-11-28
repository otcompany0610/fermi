<?php

namespace App\Services;

use App\Enums\Env;
use App\Facades\DGIIClient;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Throwable;

class DGIIAPIService
{
    public function __construct(protected DGIIAuthService $auth) {}

    /**
     * @throws RequestException
     * @throws Throwable
     * @throws ConnectionException
     */
    public function sendECF(Env $env, string $companyId, string $xmlPath): array
    {
        $token = $this->auth->getAccessToken($env, $companyId);

        return DGIIClient::send($env, $token, $xmlPath);
    }

    /**
     * @throws RequestException
     * @throws Throwable
     * @throws ConnectionException
     */
    public function sendACECF(Env $env, string $companyId, string $xmlPath): array
    {
        $token = $this->auth->getAccessToken($env, $companyId);

        return DGIIClient::sendACECF($env, $token, $xmlPath);
    }

    /**
     * @throws RequestException
     * @throws Throwable
     * @throws ConnectionException
     */
    public function sendRFCE(Env $env, string $companyId, string $xmlPath): array
    {
        $token = $this->auth->getAccessToken($env, $companyId);

        return DGIIClient::sendRFCE($env, $token, $xmlPath);
    }

    /**
     * @throws RequestException
     * @throws Throwable
     * @throws ConnectionException
     */
    public function searchByTrackid(Env $env, string $companyId, string $trackId): array
    {
        $token = $this->auth->getAccessToken($env, $companyId);

        return DGIIClient::searchByTrackid($env, $token, $trackId);
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     * @throws Throwable
     */
    public function searchSequenceNumberInDGII(Env $env, string $companyId, string $identification, string $sequenceNumber): array
    {
        $token = $this->auth->getAccessToken($env, $companyId);

        return DGIIClient::searchTrackIdList($env, $token, $identification, $sequenceNumber);
    }

    public function getQRLink(Env|string $env, string $senderIdentification, string $sequenceNumber, string $total, string $securityCode, string $date, string $signatureDate, ?string $buyerIdentification = null): string
    {
        return DGIIClient::getQRLink($env, $senderIdentification, $sequenceNumber, $total, $securityCode, $date, $signatureDate, $buyerIdentification);
    }

    public function getRFCEQRLink(Env|string $env, string $senderIdentification, string $sequenceNumber, string $total, string $securityCode): string
    {
        return DGIIClient::getRFCEQRLink($env, $senderIdentification, $sequenceNumber, $total, $securityCode);
    }
}
