<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
class ReportGeneratedNotification extends Notification
{
    use Queueable;

    protected $report;

    public function __construct(Report $report)
    {
        $this->report = $report;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Nouveau rapport de performance disponible')
            ->line("Un nouveau rapport {$this->report->type} est disponible.")
            ->line("Période: {$this->report->period_start->format('d/m/Y')} - {$this->report->period_end->format('d/m/Y')}")
            ->action('Consulter le rapport', url("/reports/{$this->report->id}"))
            ->line('Merci de faire confiance à Level Boost!');
    }

    public function toArray($notifiable)
    {
        return [
            'report_id' => $this->report->id,
            'type' => $this->report->type,
            'metrics' => $this->report->metrics,
        ];
    }
}
