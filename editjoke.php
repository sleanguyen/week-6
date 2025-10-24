<?php
include __DIR__ . '/includes/DatabaseConnection.php';

try {
    if (isset($_POST['jokeid'])) {
        $sql = 'UPDATE joke SET joketext = :joketext WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']);
        $stmt->bindValue(':id', $_POST['jokeid']);
        $stmt->execute();

        header('Location: jokes.php');
        exit();
    } elseif (isset($_GET['id'])) {
        $sql = 'SELECT * FROM joke WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $_GET['id']);
        $stmt->execute();
        $joke = $stmt->fetch();

        if (!$joke) {
            throw new Exception('Joke not found');
        }

        $title = 'Edit joke';

        ob_start();
        include __DIR__ . '/templates/editjoke.html.php';
        $output = ob_get_clean();
    } else {
        throw new Exception('No joke ID provided');
    }
} catch (Exception $e) {
    $title = 'Error editing joke';
    $output = 'Error editing joke: ' . $e->getMessage();
}

include __DIR__ . '/templates/layout.html.php';
