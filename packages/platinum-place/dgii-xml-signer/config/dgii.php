<?php

return [
    'domains' => [
        'ecf' => env('DGII_ECF_DOMAIN', 'https://ecf.dgii.gov.do'),
        'fc' => env('DGII_FC_DOMAIN', 'https://fc.dgii.gov.do'),
        'statusecf' => env('DGII_STATUS_ECF_DOMAIN', 'https://statusecf.dgii.gov.do'),
    ],

    'http' => [
        'timeout' => env('DGII_HTTP_TIMEOUT', 60),
        'connect_timeout' => env('DGII_HTTP_CONNECT_TIMEOUT', 10),
        'retry' => [
            'times' => env('DGII_HTTP_RETRY_TIMES', 2),
            'sleep' => env('DGII_HTTP_RETRY_SLEEP', 200),
        ],
        'verify' => env('DGII_HTTP_VERIFY', true),
        'throw' => env('DGII_HTTP_THROW', true),
    ],

    'rules' => [
        'fc_limit' => env('DGII_FC_LIMIT', 250000),
    ],

    'endpoints' => [
        'seed' => env('DGII_ENDPOINT_SEED', '/autenticacion/api/autenticacion/semilla'),
        'validate_seed' => env('DGII_ENDPOINT_VALIDATE_SEED', '/autenticacion/api/autenticacion/validarsemilla'),
        'electronic_invoices' => env('DGII_ENDPOINT_ELECTRONIC_INVOICES', '/recepcion/api/facturaselectronicas'),
        'status_query' => env('DGII_ENDPOINT_STATUS_QUERY', '/consultaresultado/api/consultas/estado'),
        'trackids_query' => env('DGII_ENDPOINT_TRACKIDS_QUERY', '/consultatrackids/api/trackids/consulta'),
        'ecf_reception' => env('DGII_ENDPOINT_ECF_RECEPTION', '/recepcionfc/api/recepcion/ecf'),
        'commercial_approval' => env('DGII_ENDPOINT_COMMERCIAL_APPROVAL', '/aprobacioncomercial/api/aprobacioncomercial'),
    ],
];
