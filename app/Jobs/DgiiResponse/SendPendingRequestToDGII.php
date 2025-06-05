<?php

namespace App\Jobs\DgiiResponse;

use App\Models\DgiiResponse;
use DGII\API\Status;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendPendingRequestToDGII implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(protected ?string $tenant = null)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $builder = DgiiResponse::whereIn('status', [Status::state1, Status::state2]);

        if ($this->tenant) {
            $builder->whereHas('xml', function ($query) {
                $query->where('company_id', $this->tenant);
            });
        } else {
            $builder->whereHas('xml.company', function ($query) {
                $query->where('auto_send_dgii', true);
            });
        }

        $builder->each(function (DgiiResponse $dgiiResponse) {
            if ($dgiiResponse->track_id === null) {
                SendToDGII::dispatch($dgiiResponse);
            } else {
                ValidateInDGII::dispatch($dgiiResponse);
            }
        });
    }
}
