<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $messageInput = htmlspecialchars(trim($_POST['message']));

    if (!empty($name) && !empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $data = "$name | $email | $messageInput" . PHP_EOL;

        file_put_contents("data.txt", $data, FILE_APPEND);

        $csvData = [$name, $email, $messageInput];
        $fp = fopen("data.csv", "a");
        fputcsv($fp, $csvData);
        fclose($fp);

        $message = "✅ Your form was submitted successfully!";
    } else {
        $message = "❌ Please enter valid data.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Submission</title>
</head>
<body>
<h2>Submit Your Details</h2>

<?php if ($message): ?>
    <p style="color: green;"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST" action="">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Message:</label><br>
    <textarea name="message" rows="4" required></textarea><br><br>

    <button type="submit">Submit</button>
</form>

</body>
</html>
