<?php
try {
    include __DIR__ . '/includes/DatabaseConnection.php';

    if (isset($_POST['joketext']) && $_POST['joketext'] != '') {

        $imagePath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/images/';
            $imageName = basename($_FILES['image']['name']);
            $targetPath = $uploadDir . $imageName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                // Lưu đường dẫn tương đối vào database
                $imagePath = 'images/' . $imageName;
            }
        }

        $sql = 'INSERT INTO joke (joketext, jokedate, imagePath, authorid)
                VALUES (:joketext, CURDATE(), :imagePath, 1)';

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']);
        $stmt->bindValue(':imagePath', $imagePath);
        $stmt->execute();

        header('Location: jokes.php');
        exit();
    } else {
        $title = 'Add a new joke';

        ob_start();
        include __DIR__ . '/templates/addjoke.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include __DIR__ . '/templates/layout.html.php';
