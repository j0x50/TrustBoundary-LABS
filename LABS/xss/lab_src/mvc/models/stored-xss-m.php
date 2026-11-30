<?php

function print_posts($conn) {
    $sql_query = "SELECT * FROM stored_xss;";
    $response = pg_query($conn, $sql_query);
    if (!$response) {
        echo "Error";
    } else {
        $result = pg_fetch_all($response);
        header("Content-Type: application/json");
        echo json_encode($result);
    }   
}

function add_post($conn) {
    $post_body = $_POST["post-body"];

    $sql_query = "INSERT INTO stored_xss (body) VALUES ($1)";
    $response = pg_query_params($conn, $sql_query, [$post_body]);

    if ($response == false) {
        echo "Failed to create a new post !";
    } else {
        echo "New post succesfully created !";
    }
}

function remove_post($conn) {
    $post_id = $_GET['post_id'];
    $sql_query = "DELETE FROM stored_xss WHERE post_id = $1";

    $response = pg_query_params($conn, $sql_query, [$post_id]);

    if (!$response) {
        echo "Error deleting post number $post_id";
    } else {
        echo "Succesfully deleted post number $post_id";
    }
}

?>