<?php

namespace App\Jobs;

use App\Models\Task;
use App\Services\AIService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class AnalyzeTaskAI implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        protected Task $task
    ) {}

    /**
     * Execute the job.
     */
    public function handle(AIService $aiService): void
    {
        $context = [
            'priority' => $this->task->priority,
            'status' => $this->task->status,
            'due_date' => $this->task->due_date,
        ];

        try {
            $aiData = $aiService->analyzeTask(
                $this->task->title, 
                $this->task->description ?? '', 
                $context
            );

            $this->task->update([
                'ai_summary' => $aiData['ai_summary'],
                'ai_priority' => $aiData['ai_priority'],
            ]);
            
            Log::info("AI Analysis completed for Task #{$this->task->id}");
        } catch (\Exception $e) {
            Log::error("Failed to analyze Task #{$this->task->id} in background: " . $e->getMessage());
        }
    }
}
