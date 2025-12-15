<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\Middleware\RateLimited;

class SendMailableJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $mailable;
    public $to;

    /**
     * Create a new job instance.
     *
     * @param \Illuminate\Mail\Mailable $mailable
     * @param string|array $to
     */
    public function __construct($mailable, $to)
    {
        $this->mailable = $mailable;
        $this->to = $to;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        Mail::to($this->to)->send($this->mailable);
    }

    /**
     * Rate limit middleware for this job.
     * Uses the "send-mails" limiter defined in AppServiceProvider.
     */
    public function middleware()
    {
        return [new RateLimited('send-mails')];
    }
}
