<?php
try {
    include __DIR__ . '/includes/DatabaseConnection.php';

    $sql = 'SELECT joke.id AS joke_id, joketext, jokedate, imagePath, author.name, author.email
            FROM joke
            INNER JOIN author ON joke.authorid = author.id';

    $result = $pdo->query($sql);
    $jokes = $result->fetchAll(PDO::FETCH_ASSOC);

    $title = 'Jokes list';

    ob_start();
    include __DIR__ . '/templates/jokes.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include __DIR__ . '/templates/layout.html.php';
