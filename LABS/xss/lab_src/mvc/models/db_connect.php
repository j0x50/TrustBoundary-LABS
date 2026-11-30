<?php

function db_connect () {
    $host = getenv('DOCKER_DB_HOST');
    $database = getenv('DOCKER_DB_DATABASE');
    $username = getenv('DOCKER_DB_USERNAME');
    $password = getenv('DOCKER_DB_PASSWORD');

    $conn = pg_connect("host=$host dbname=$database user=$username password=$password");

    if ($conn == false) {
        echo "Connection to $database failed !\n";
    }
    return $conn;
}

?>