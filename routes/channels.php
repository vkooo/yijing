<?php

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated UserEvent can listen to the channel.
|
*/

Broadcast::channel('App.UserEvent.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
