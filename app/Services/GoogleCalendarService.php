<?php

namespace App\Services;

use Google\Client as GoogleClient;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use App\Models\GoogleCalendarToken;

class GoogleCalendarService
{
    public static function forUser($user): Calendar
    {
        $token = $user->googleCalendarToken;
        if (!$token) {
            throw new \Exception("Usuário não conectado ao Google Calendar");
        }

        $client = new GoogleClient();
        $client->setAuthConfig(storage_path('app/google/credentials.json'));
        $client->setAccessToken([
            'access_token'  => $token->access_token,
            'refresh_token' => $token->refresh_token,
            'expires_in'    => now()->diffInSeconds($token->expires_at, false),
        ]);

        if ($client->isAccessTokenExpired()) {
            $client->fetchAccessTokenWithRefreshToken($token->refresh_token);
            $newToken = $client->getAccessToken();

            $token->update([
                'access_token' => $newToken['access_token'],
                'expires_at'   => now()->addSeconds($newToken['expires_in']),
            ]);
        }

        return new Calendar($client);
    }

    public static function storeEvent($user, array $data)
    {
        $service = self::forUser($user);

        $event = new Event([
            'summary'             => $data['summary'] ?? '',
            'description'         => $data['description'] ?? '',
            'location'            => $data['location'] ?? '',
            'start'               => [
                'dateTime' => $data['start'] ?? now()->format('Y-m-d\TH:i:sP'),
                'timeZone' => $data['timeZone'] ?? 'America/Sao_Paulo',
            ],
            'end'                 => [
                'dateTime' => $data['end'] ?? now()->addHour()->format('Y-m-d\TH:i:sP'),
                'timeZone' => $data['timeZone'] ?? 'America/Sao_Paulo',
            ],
            'attendees'           => $data['attendees'] ?? [], // [['email'=>'x@exemplo.com']]
            'organizer'           => $data['organizer'] ?? null, // ['email'=>'owner@exemplo.com']
            'colorId'             => $data['colorId'] ?? null,
            'recurrence'          => $data['recurrence'] ?? null, // ['RRULE:FREQ=WEEKLY;COUNT=10']
            'reminders'           => $data['reminders'] ?? ['useDefault' => true],
            'attendeesOmitted'    => $data['attendeesOmitted'] ?? false,
            'guestsCanModify'     => $data['guestsCanModify'] ?? false,
            'guestsCanInviteOthers'=> $data['guestsCanInviteOthers'] ?? false,
            'guestsCanSeeOtherGuests'=> $data['guestsCanSeeOtherGuests'] ?? true,
            'source'              => $data['source'] ?? null, // ['url'=>'https://meusite.com','title'=>'Detalhes']
            'extendedProperties'  => $data['extendedProperties'] ?? null,
            'attachments'         => $data['attachments'] ?? null,
        ]);

        return $service->events->insert($data['calendarId'] ?? 'primary', $event);
    }
}
