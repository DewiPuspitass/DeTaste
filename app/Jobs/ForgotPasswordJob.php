<?php

namespace App\Jobs;

use App\Mail\ForgotPasswordMail;
use App\Models\User;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly string $email,
        private readonly string $setupUrl,
        private readonly string $token
    )
    {
        $this->onQueue('auth.api');
    }

    public function tags(): array
    {
        return['forgot-password', 'email:' . $this->email];
    }

    /**
     * Execute the job.
     * @throws Exception
     */
    public function handle(): void
    {
        try {
            $user = User::query()->where('email', '=', $this->email)->first();
            Mail::mailer()->to($this->email)->send(new ForgotPasswordMail($user, $this->setupUrl, $this->token));
        } catch (Exception $e) {
            Log::error('ForgetPasswordJob error: ' . $e->getMessage());
            throw $e;
        }
    }
}
