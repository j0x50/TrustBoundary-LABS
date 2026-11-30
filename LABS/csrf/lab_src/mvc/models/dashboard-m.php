<?php

function getUserBalance($conn): float|false
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION["user_id"])) {
        return false;
    }

    $result = pg_query_params(
        $conn,
        "SELECT balance
         FROM users
         WHERE user_id = $1",
        [$_SESSION["user_id"]]
    );

    if (!$result) {
        return false;
    }

    $user = pg_fetch_assoc($result);
    pg_free_result($result);

    if (!$user) {
        return false;
    }

    return (float) $user["balance"];
}

?>