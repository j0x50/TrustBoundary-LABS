<?php

function loginUser($conn, string $username, string $password): bool
{
    $username = trim($username);

    if ($username === "" || $password === "") {
        return false;
    }

    $result = pg_query_params(
        $conn,
        "SELECT user_id, username, password
         FROM users
         WHERE username = $1",
        [$username]
    );

    if (!$result) {
        return false;
    }

    if (!$user = pg_fetch_assoc($result)) {
        pg_free_result($result);

        return false;
    }
    
    pg_free_result($result);

    if ($password !== $user["password"]) {
        return false;
    }

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["user_id"];
    $_SESSION["username"] = $user["username"];

    return true;
}

function logoutUser(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (isset($_SESSION["user_id"])) {
        $_SESSION = [];

        // Remove the session cookie from the client.
        setcookie(session_name(), '', time() - 3600, '/');

        session_destroy();
    }
}

?>