<?php

function transferMoney($conn, string $recipientUsername, string $amount): bool
{
    // Initialize variables
    $senderUsername = $_SESSION["username"];

    // 1. Check the recipient and the sender are not the same user
    if ($senderUsername === $recipientUsername) {
        error_log("Recipient cannot be the sender!");
        return false;
    }

    // 2. Check if the recipient exists in the database
    $sql = "SELECT EXISTS (
                SELECT 1
                FROM users
                WHERE username = $1
            )";

    $result = pg_query_params($conn, $sql, [$recipientUsername]);

    if (!$result || pg_fetch_result($result, 0, 0) !== 't') {
        error_log("Recipient does not exist or query failed!");
        pg_query($conn, "ROLLBACK");
        return false;
    }

    // 3. Reduce the sender's account balance
    $sql = "UPDATE users
            SET balance = balance - $1
            WHERE username = $2";

    $result = pg_query_params($conn, $sql, [$amount, $senderUsername]);

    if (!$result || pg_affected_rows($result) !== 1) {
        error_log("Failed to reduce sender balance: " . pg_last_error($conn));
        pg_query($conn, "ROLLBACK");
        return false;
    }
    
    // 4. Increase the recipient's account balance
    $sql = "UPDATE users
            SET balance = balance + $1
            WHERE username = $2";

    $result = pg_query_params($conn, $sql, [$amount, $recipientUsername]);

    if (!$result || pg_affected_rows($result) !== 1) {
        error_log("Failed to reduce sender balance: " . pg_last_error($conn));
        pg_query($conn, "ROLLBACK");
        return false;
    }

    return true;
}

?>