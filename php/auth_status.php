<?php

require_once __DIR__ . '/bootstrap.php';

SessionManager::start();
$user = SessionManager::currentUser();

JsonResponse::send([
    'logged_in' => $user !== null,
    'user' => $user,
]);
