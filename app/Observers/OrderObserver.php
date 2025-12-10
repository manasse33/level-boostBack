<?php

namespace App\Observers;

use App\Models\Order;
class OrderObserver
{
    public function created(Order $order)
    {
        // Notifier le client
        $order->user->notify(new OrderCreatedNotification($order));

        // Notifier l'équipe commerciale
        $salesTeam = User::where('role', 'sales')->get();
        foreach ($salesTeam as $member) {
            $member->notify(new NewOrderForTeamNotification($order));
        }

        // Créer les tâches initiales
        $this->createInitialTasks($order);
    }

    public function updated(Order $order)
    {
        if ($order->isDirty('status')) {
            $order->user->notify(new OrderStatusChangedNotification($order));
        }

        if ($order->isDirty('payment_status') && $order->payment_status === 'paid') {
            $order->user->notify(new OrderPaymentConfirmedNotification($order));
        }
    }

    private function createInitialTasks(Order $order)
    {
        $tasks = [
            ['type' => 'brief', 'title' => 'Brief client'],
            ['type' => 'content', 'title' => 'Création contenu'],
            ['type' => 'approval', 'title' => 'Validation client'],
            ['type' => 'publication', 'title' => 'Publication'],
        ];

        foreach ($tasks as $task) {
            // Créer les tâches dans un système de gestion de projet
        }
    }
}
