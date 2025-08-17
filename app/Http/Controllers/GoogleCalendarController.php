<?php

namespace App\Http\Controllers;

use App\Models\GoogleCalendarToken;
use App\Services\GoogleCalendarService;
use Google\Client as GoogleClient;
use Google\Service\Calendar;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class GoogleCalendarController extends Controller
{
    public function connect()
    {
        $client = new GoogleClient();
        $client->setAuthConfig(storage_path('app/google/credentials.json'));
        $client->setRedirectUri(route('google.callback'));
        $client->addScope(Calendar::CALENDAR);
        $client->setAccessType('offline');
        $client->setPrompt('consent');

        return redirect($client->createAuthUrl());
    }

    public function callback(Request $request)
    {
        $client = new GoogleClient();
        $client->setAuthConfig(storage_path('app/google/credentials.json'));
        $client->setRedirectUri(route('google.callback'));

        $token = $client->fetchAccessTokenWithAuthCode($request->code);

        GoogleCalendarToken::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'access_token'  => $token['access_token'],
                'refresh_token' => $token['refresh_token'] ?? null,
                'expires_at'    => now()->addSeconds($token['expires_in']),
            ]
        );

        return redirect()->route('home')->with('success', 'Google Calendar conectado!');
    }

    public function store(Request $request)
    {
        GoogleCalendarService::storeEvent(auth()->user(), [
            'summary'     => $request->summary,
            'description' => $request->description,
            'start'       => $request->start, // formato: 2025-08-15T10:00:00-03:00
            'end'         => $request->end,   // formato: 2025-08-15T11:00:00-03:00
            'timeZone'    => 'America/Sao_Paulo',
        ]);

        return back()->with('success', 'Evento criado com sucesso no Google Calendar!');
    }
}
