<?php

namespace App\Services;

use App\Enums\CommunicationDirection;
use App\Enums\NotificationType;
use App\Mail\ClientCommunicationMail;
use App\Models\Client;
use App\Models\Communication;
use App\Models\CrmNotification;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class CommunicationService
{
    public function send(User $user, Client $client, string $subject, string $body): Communication
    {
        $communication = Communication::create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'direction' => CommunicationDirection::Sent,
            'subject' => $subject,
            'body' => $body,
            'from_email' => $user->email,
            'to_email' => $client->email ?? 'no-email@client.local',
            'read' => true,
        ]);

        if ($client->email) {
            Mail::to($client->email)->send(new ClientCommunicationMail($communication));
        }

        return $communication;
    }

    public function recordReceived(User $user, Client $client, string $subject, string $body, string $fromEmail): Communication
    {
        $communication = Communication::create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'direction' => CommunicationDirection::Received,
            'subject' => $subject,
            'body' => $body,
            'from_email' => $fromEmail,
            'to_email' => $user->email,
            'read' => false,
        ]);

        $this->notifyReceived($user, $communication);

        return $communication;
    }

    public function notifyReceived(User $user, Communication $communication): void
    {
        CrmNotification::create([
            'user_id' => $user->id,
            'title' => 'New message from '.$communication->client->fullName(),
            'message' => $communication->subject,
            'type' => NotificationType::Info,
            'read' => false,
        ]);
    }
}
