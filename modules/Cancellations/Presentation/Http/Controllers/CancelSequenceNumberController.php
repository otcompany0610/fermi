<?php

namespace Modules\Cancellations\Presentation\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Repositories\CertRepository;
use Illuminate\Http\Request;
use Modules\Cancellations\Presentation\Http\Requests\CancelSequenceNumberRequest;
use Modules\DgiiXmlSigner\Application\Collections\CancellationCollection;
use Modules\DgiiXmlSigner\Application\Collections\SequenceRangeCollection;
use Modules\DgiiXmlSigner\Application\Contracts\DgiiApiInterface;
use Modules\DgiiXmlSigner\Application\Contracts\SignManagerInterface;
use Modules\DgiiXmlSigner\Application\DTOs\AnecfDTO;
use Modules\DgiiXmlSigner\Application\DTOs\CancellationDTO;
use Modules\DgiiXmlSigner\Application\DTOs\CertificateSignerDTO;
use Modules\DgiiXmlSigner\Application\DTOs\SenderProfileDTO;
use Modules\DgiiXmlSigner\Application\DTOs\SequenceRangeDTO;

class CancelSequenceNumberController extends Controller
{
    public function __construct(
        protected SignManagerInterface $signManager,
        protected DgiiApiInterface $dgiiApi,
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(CancelSequenceNumberRequest $request, string $tenant)
    {
        $company = Company::find($tenant);
        $cert = app(CertRepository::class)->getCert($tenant);

        $cancellationCollection = new CancellationCollection;
        $sequenceRangeCollection = new SequenceRangeCollection;

        foreach ($request->cancellations as $cancellation) {
            foreach ($cancellation['sequence_ranges'] as $sequenceRange) {
                $sequenceRangeCollection->add(
                    new SequenceRangeDTO(
                        $sequenceRange['from'],
                        $sequenceRange['to'],
                    )
                );
            }

            $cancellationCollection->add(
                new CancellationDTO(
                    $cancellation['type'],
                    $cancellation['quantity'],
                    $sequenceRangeCollection,
                )
            );
        }

        $anecfDTO = new AnecfDTO(
            $company->identification,
            $cancellationCollection
        );

        $signedXmlDTO = new CertificateSignerDTO($cert->content, $cert->password);

        $signedXml = $this->signManager->signAnecf($anecfDTO, $signedXmlDTO);

        $token = $this->dgiiApi->fetchAccessToken(
            new SenderProfileDTO(
                $company->identification,
                $company->dgii_env->name
            ),
            $signedXmlDTO
        );

        dd($token);

        $xmlPath = 'companies/' . $tenant . '/cancellations/' . now()->timestamp . '.xml';
        \Storage::put($xmlPath, $signedXml);

        return response()->json(['xml' => $signedXml]);
    }
}
