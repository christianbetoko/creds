<?php

namespace App\Services;

use App\Mail\NewsletterMail;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class NewsletterSender
{
    /** Envoie la campagne à tous les abonnés actifs ; un échec individuel n'interrompt pas l'envoi. */
    public function send(NewsletterCampaign $campaign): NewsletterCampaign
    {
        $sent = 0;
        $failed = 0;

        NewsletterSubscriber::where('status', 'subscribed')->each(function (NewsletterSubscriber $subscriber) use ($campaign, &$sent, &$failed) {
            if (! $subscriber->unsubscribe_token) {
                $subscriber->update(['unsubscribe_token' => Str::random(40)]);
            }

            try {
                Mail::to($subscriber->email)->send(new NewsletterMail($campaign, $subscriber));
                $sent++;
            } catch (\Throwable $e) {
                $failed++;
                Log::error('Échec newsletter vers '.$subscriber->email.' : '.$e->getMessage());
            }
        });

        $campaign->update([
            'status' => 'sent',
            'recipients_count' => $sent,
            'failed_count' => $failed,
            'sent_at' => now(),
        ]);

        return $campaign;
    }
}
