<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submission Successful</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="success-card">
    <h2>Application Submitted Successfully 🎉</h2>

    <div class="info-box"><strong>Name:</strong> <?php echo $_POST['name']; ?></div>
    <div class="info-box"><strong>Email:</strong> <?php echo $_POST['email']; ?></div>
    <div class="info-box"><strong>Phone:</strong> <?php echo $_POST['phone']; ?></div>
    <div class="info-box"><strong>Gender:</strong> <?php echo $_POST['gender']; ?></div>
    <div class="info-box"><strong>Course:</strong> <?php echo $_POST['course']; ?></div>
</div>

</body>
</html>
