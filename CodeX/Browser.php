<?php
$file = $_GET['file'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
  <title>HTML Viewer</title>
  <link rel="stylesheet" type="text/css" href="style.css">
  <link rel="stylesheet" type="image/png" href="logo.png">
</head>
<body>

<?php if ($file): ?>
  <iframe src="uploads/<?php echo htmlspecialchars($file); ?>"
          width="100%" height="600"></iframe>
<?php else: ?>
  <p>No file selected</p>
<?php endif; ?>

</body>
</html>
