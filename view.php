<?php
include 'config.php';

// Handle search input
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT * FROM reservations 
        WHERE name LIKE '%$search%' OR email LIKE '%$search%' 
        ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>View Reservations - TasteHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2 class="mb-4">📋 All Reservations</h2>

  <!-- Search Form -->
  <form method="GET" class="mb-3">
    <input type="text" name="search" class="form-control" 
           placeholder="Search by Name or Email" 
           value="<?php if(isset($_GET['search'])) echo $_GET['search']; ?>">
  </form>

  <!-- Table -->
  <table class="table table-bordered table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Date</th>
        <th>Guests</th>
        <th>Created At</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
    ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo $row['name']; ?></td>
          <td><?php echo $row['email']; ?></td>
          <td><?php echo $row['phone']; ?></td>
          <td><?php echo $row['date']; ?></td>
          <td><?php echo $row['guests']; ?></td>
          <td><?php echo $row['created_at']; ?></td>
          <td>
            <!-- Corrected Edit button -->
            <a href="update.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
            
            <!-- Corrected Delete button -->
            <a href="delete.php?id=<?php echo $row['id']; ?>" 
               class="btn btn-danger btn-sm" 
               onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
          </td>
        </tr>
    <?php
        }
    } else {
        echo "<tr><td colspan='8' class='text-center'>No reservations found</td></tr>";
    }
    ?>
    </tbody>
  </table>
</div>
</body>
</html>
