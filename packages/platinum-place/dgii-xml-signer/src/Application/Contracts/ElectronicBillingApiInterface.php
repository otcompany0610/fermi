<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Contracts;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use PlatinumPlace\DgiiXmlSigner\Application\Responses\SendAuthSeedResponse;

interface ElectronicBillingApiInterface
{
    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function fetchAuthSeed(string $env): string;

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function sendAuthSeed(string $env, string $xmlPath): SendAuthSeedResponse;

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function sendEcf(string $env, string $token, string $xmlPath): array;

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function searchByTrackid(string $env, string $token, string $trackId): array;

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function searchTrackIdList(string $env, string $token, string $senderIdentification, string $sequenceNumber): array;

    public function fetchQrLink(string $env, string $senderIdentification, string $sequenceNumber, string $total, string $securityCode, string $date, string $signatureDate, ?string $buyerIdentification = null): string;

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function sendRfce(string $env, string $token, string $xmlPath): array;

    public function fetchRfceQrLink(string $env, string $senderIdentification, string $sequenceNumber, string $total, string $securityCode): string;

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function sendAcecf(string $env, string $token, string $xmlPath): array;

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function sendAnecf(string $env, string $token, string $xmlPath): array;
}
