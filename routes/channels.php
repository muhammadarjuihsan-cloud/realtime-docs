<?php

use Illuminate\Support\Facades\Broadcast;

// UBAH: Untuk Presence Channel, kembalikan array berisi data user
Broadcast::channel('document.{documentId}', function ($user, $documentId) {
    if ($user) {
        return [
            'id' => $user->id,
            'name' => $user->name,
        ];
    }
});

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
