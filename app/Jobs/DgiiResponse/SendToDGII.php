<?php

namespace App\Jobs\DgiiResponse;

use App\Enums\XmlType;
use App\Http\Controllers\DgiiResponseController;
use App\Models\DgiiResponse;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendToDGII implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    /**
     * The number of seconds after which the job's unique lock will be released.
     */
    public int $uniqueFor = 3600;

    /**
     * Get the unique ID for the job.
     */
    public function uniqueId(): string
    {
        return $this->record->id;
    }

    /**
     * Create a new job instance.
     */
    public function __construct(protected DgiiResponse $record)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        app(DgiiResponseController::class)->sendDgii($this->record->xml->company_id, $this->record->id);

        if ($this->record->xml->type == XmlType::ecf) {
            ValidateInDGII::dispatch($this->record);
        }
    }
}
