<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ProcessQueueWithPause extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'process:queue-pause {--count=0 : Number of iterations (0 = infinite)} {--sleep=1 : Seconds to sleep between iterations} {--tries=3 : Job tries}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process the queue one job at a time with a pause between each run (useful to avoid provider rate limits)';

    public function handle()
    {
        $count = (int) $this->option('count');
        $sleep = (int) $this->option('sleep');
        $tries = (int) $this->option('tries');

        $this->info("Starting queue processor with sleep={$sleep}s tries={$tries} count=" . ($count === 0 ? 'infinite' : $count));

        $i = 0;
        while ($count === 0 || $i < $count) {
            $i++;

            $this->info("Iteration {$i}: running one job...");

            // Run the worker once. This reuses the built-in command.
            Artisan::call('queue:work', ['--once' => true, '--tries' => $tries]);
            $output = Artisan::output();
            $this->line($output);

            $this->info("Sleeping for {$sleep} seconds...");
            sleep($sleep);
        }

        $this->info('Finished processing queue with pauses.');
        return 0;
    }
}
