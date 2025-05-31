<?php

namespace App\Jobs\DgiiResponse;

use App\Models\DgiiResponse;
use DGII\API\Status;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SearchPendingResponses implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        DgiiResponse::whereIn('status', Status::pendingStatus())
            ->whereHas('xml.company', function ($query) {
                $query->where('auto_send_dgii', true);
            })
            ->each(function (DgiiResponse $dgiiResponse) {
                if ($dgiiResponse->track_id) {
                    ValidateInDGII::dispatch($dgiiResponse);
                } else {
                    SendToDGII::dispatch($dgiiResponse);
                }
            });
    }
}
