<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;

class FirebaseNotificationService
{
    public static function send(
        $token,
        $title,
        $body
    ) {

        $messaging =
            (new Factory)
            ->withServiceAccount(
                storage_path(
                    'app/firebase/firebase-adminsdk.json'
                )
            )
            ->createMessaging();

        $message = CloudMessage::fromArray([
            'token' => $token,
            'notification' => [
                'title' => $title,
                'body' => $body,
            ],
        ]);

        $messaging->send($message);
    }
}