<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);

    if (empty($title) || empty($content)) {
        $message = "All fields are required.";
    } else {
        $time = date("Y-m-d H:i:s");
        $note = $time . " | " . $title . " | " . $content . PHP_EOL;
        file_put_contents("notes.txt", $note, FILE_APPEND);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple Notes</title>
    <style>
        body {
            background: #fff9c4;
            font-family: Arial;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        form {
            background: #ffeb3b;
            padding: 20px;
            border-radius: 10px;
            margin-top: 50px;
            width: 300px;
        }

        input, textarea {
            width: 100%;
            margin-bottom: 10px;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 8px;
            background: #fbc02d;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .note {
            background: #fff176;
            padding: 10px;
            border-radius: 8px;
            margin: 10px;
            width: 300px;
        }

        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>

<form method="POST">
    <h3>Add Note</h3>

    <?php if ($message != "") echo "<p class='error'>$message</p>"; ?>

    <input type="text" name="title" placeholder="Note title">
    <textarea name="content" placeholder="Note content"></textarea>
    <button type="submit">Submit</button>
</form>

<?php
if (file_exists("notes.txt")) {
    $notes = file("notes.txt");

    foreach ($notes as $note) {
        echo "<div class='note'>" . htmlspecialchars($note) . "</div>";
    }
}
?>

</body>
</html>
