<?php
include 'config.php';

$row = null; // initialize

// STEP 1: Check if id is set
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // force integer (security)

    // Fetch record from DB
    $sql = "SELECT * FROM reservations WHERE id=$id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        die("<div style='color:red; font-weight:bold;'>❌ Record not found!</div>");
    }
} else {
    die("<div style='color:red; font-weight:bold;'>❌ No ID provided in URL!</div>");
}

// STEP 2: Handle form submission (Update record)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $phone  = $_POST['phone'];
    $date   = $_POST['date'];
    $guests = $_POST['guests'];

    $sql = "UPDATE reservations 
            SET name='$name', email='$email', phone='$phone', date='$date', guests='$guests'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        // Redirect back to view page after update
        header("Location: view.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Reservation - TasteHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

  <h2 class="mb-4">✏️ Edit Reservation</h2>

  <form method="POST" class="border p-4 rounded bg-light shadow-sm">
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input type="text" name="name" class="form-control" 
             value="<?php echo isset($row['name']) ? $row['name'] : ''; ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" 
             value="<?php echo isset($row['email']) ? $row['email'] : ''; ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Phone</label>
      <input type="text" name="phone" class="form-control" 
             value="<?php echo isset($row['phone']) ? $row['phone'] : ''; ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Date</label>
      <input type="date" name="date" class="form-control" 
             value="<?php echo isset($row['date']) ? $row['date'] : ''; ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Guests</label>
      <input type="number" name="guests" class="form-control" 
             value="<?php echo isset($row['guests']) ? $row['guests'] : ''; ?>" required>
    </div>

    <button type="submit" class="btn btn-success">✅ Update</button>
    <a href="view.php" class="btn btn-secondary">⬅ Back</a>
  </form>

</body>
</html>
