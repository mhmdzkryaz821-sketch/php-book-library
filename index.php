<?php

session_start();

$genres = ["Fiction", "Non-Fiction", "Science", "History", "Biography", "Technology"];

if (!isset($_SESSION['books'])) {
    $_SESSION['books'] = [
        ["id" => 1, "title" => "The Great Gatsby", "author" => "F. Scott Fitzgerald", "genre" => "Fiction", "year" => 1925, "pages" => 180],
        ["id" => 2, "title" => "A Brief History of Time", "author" => "Stephen Hawking", "genre" => "Science", "year" => 1988, "pages" => 256],
        ["id" => 3, "title" => "Steve Jobs", "author" => "Walter Isaacson", "genre" => "Biography", "year" => 2011, "pages" => 656]
    ];
}

$books = &$_SESSION['books'];
$errors = [];
$submittedData = ['title' => '', 'author' => '', 'genre' => '', 'year' => '', 'pages' => ''];


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    

    if (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $delete_id = (int)$_POST['id'];
        $_SESSION['books'] = array_values(array_filter($_SESSION['books'], function($book) use ($delete_id) {
            return $book['id'] !== $delete_id;
        }));
        $_SESSION["success"] = "Book deleted successfully!";
        header("Location: index.php");
        exit;
    }

    $submittedData = [
        'title'  => htmlspecialchars(trim($_POST['title'])),
        'author' => htmlspecialchars(trim($_POST['author'])),
        'genre'  => htmlspecialchars(trim($_POST['genre'])),
        'year'   => htmlspecialchars(trim($_POST['year'])),
        'pages'  => htmlspecialchars(trim($_POST['pages']))
    ];

   
    if (empty($submittedData['title']) || strlen($submittedData['title']) < 3 || strlen($submittedData['title']) > 120) {
        $errors['title'] = "Title is required (3-120 chars).";
    }
    if (empty($submittedData['author']) || count(explode(' ', $submittedData['author'])) < 2) {
        $errors['author'] = "Author name must contain at least two words.";
    }
    if (!in_array($submittedData['genre'], $genres)) {
        $errors['genre'] = "Please select a valid genre.";
    }
    if (!is_numeric($submittedData['year']) || $submittedData['year'] < 1000 || $submittedData['year'] > date("Y")) {
        $errors['year'] = "Year must be 4 digits between 1000 and " . date("Y") . ".";
    }
    if (!is_numeric($submittedData['pages']) || $submittedData['pages'] <= 0) {
        $errors['pages'] = "Pages must be a positive integer.";
    }


    if (empty($errors)) {
		
        $max_id = 0;
        foreach ($books as $book) { if ($book['id'] > $max_id) $max_id = $book['id']; }
        $new_id = $max_id + 1;

        $books[] = array_merge(['id' => $new_id], $submittedData);
        $_SESSION["success"] = "Book added successfully!";
        header("Location: index.php"); // Post/Redirect/Get pattern 
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Personal Book Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5"> <h2 class="mb-4 text-center">My Personal Book Library</h2>

    <?php if (isset($_SESSION["success"])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION["success"]; unset($_SESSION["success"]); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row"> <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h5>Add New Book</h5>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">Please fix the errors below.</div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" value="<?= $submittedData['title'] ?>">
                        <div class="invalid-feedback"><?= $errors['title'] ?? '' ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Author</label>
                        <input type="text" name="author" class="form-control <?= isset($errors['author']) ? 'is-invalid' : '' ?>" value="<?= $submittedData['author'] ?>">
                        <div class="invalid-feedback"><?= $errors['author'] ?? '' ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Genre</label>
                        <select name="genre" class="form-control <?= isset($errors['genre']) ? 'is-invalid' : '' ?>">
                            <option value="">Select Genre</option>
                            <?php foreach ($genres as $g): ?>
                                <option value="<?= $g ?>" <?= $submittedData['genre'] == $g ? 'selected' : '' ?>><?= $g ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback"><?= $errors['genre'] ?? '' ?></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Year</label>
                            <input type="number" name="year" class="form-control <?= isset($errors['year']) ? 'is-invalid' : '' ?>" value="<?= $submittedData['year'] ?>">
                            <div class="invalid-feedback"><?= $errors['year'] ?? '' ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pages</label>
                            <input type="number" name="pages" class="form-control <?= isset($errors['pages']) ? 'is-invalid' : '' ?>" value="<?= $submittedData['pages'] ?>">
                            <div class="invalid-feedback"><?= $errors['pages'] ?? '' ?></div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Add Book</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <table class="table table-striped table-hover table-bordered bg-white shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Genre</th>
                        <th>Year</th>
                        <th>Pages</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><?= $book['id'] ?></td>
                            <td><?= htmlspecialchars($book['title']) ?></td> <td><?= htmlspecialchars($book['author']) ?></td>
                            <td><?= htmlspecialchars($book['genre']) ?></td>
                            <td><?= (int)$book['year'] ?></td>
                            <td><?= (int)$book['pages'] ?></td>
                            <td>
                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $book['id'] ?>">Delete</button>
                                
                                <div class="modal fade" id="deleteModal<?= $book['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header"><h5>Confirm Delete</h5></div>
                                            <div class="modal-body">Are you sure you want to delete "<?= htmlspecialchars($book['title']) ?>"?</div>
                                            <div class="modal-footer">
                                                <form method="POST">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?= $book['id'] ?>">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>