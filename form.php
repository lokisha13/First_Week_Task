<?php
// PHP code will run before HTML
include 'config.php';  // your DB connection

$message = ""; // store success/error

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $phone  = trim($_POST['phone']);
    $date   = $_POST['date'];
    $guests = $_POST['guests'];

    // Validation
    if(empty($name) || empty($email) || empty($phone) || empty($date) || empty($guests)){
        $message = "⚠️ All fields are required!";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $message = "⚠️ Invalid email format!";
    } elseif(!is_numeric($phone) || strlen($phone) != 10){
        $message = "⚠️ Phone must be 10 digits!";
    } else {
        // Insert into DB
        $sql = "INSERT INTO reservations (name, email, phone, date, guests) 
                VALUES ('$name','$email','$phone','$date','$guests')";
        if ($conn->query($sql) === TRUE) {
            $message = "✅ Reservation Successful!";
        } else {
            $message = "❌ Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reservation - TasteHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: url("B.jpg") no-repeat center center fixed;
      background-size: cover;
    }
    .overlay {
      background-color: rgba(0, 0, 0, 0.6);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .form-card {
      width: 100%;
      max-width: 500px;
    }
  </style>
</head>
<body>
    
<div class="overlay">
  <div class="container">
    <div class="form-card mx-auto shadow-lg p-4 bg-white rounded">
      <h2 class="mb-4 text-center text-dark">Reserve Your Table 🍽️</h2>

      <!-- Show success/error message -->
      <?php if(!empty($message)) { ?>
        <div class="alert alert-info text-center"><?php echo $message; ?></div>
      <?php } ?>

      <!-- Reservation Form -->
      <form method="POST" action="" onsubmit="return validateForm()">
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" id="name" name="name" class="form-control" placeholder="Enter Name">
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" id="email" name="email" class="form-control" placeholder="Enter Email">
        </div>
        <div class="mb-3">
          <label class="form-label">Phone</label>
          <input type="text" id="phone" name="phone" class="form-control" placeholder="Enter Phone (10 digits)">
        </div>
        <div class="mb-3">
          <label class="form-label">Date</label>
          <input type="date" id="date" name="date" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Number of Guests</label>
          <input type="number" id="guests" name="guests" class="form-control" min="1" max="20">
        </div>
        <div class="d-flex justify-content-between">
          <button type="submit" class="btn btn-success">Submit</button>
          <button type="reset" class="btn btn-secondary">Clear</button>
          <a href="index.html" class="btn btn-danger">Exit</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function validateForm() {
  let name = document.getElementById("name").value.trim();
  let email = document.getElementById("email").value.trim();
  let phone = document.getElementById("phone").value.trim();
  let date = document.getElementById("date").value;
  let guests = document.getElementById("guests").value;

  if (name=="" || email=="" || phone=="" || date=="" || guests=="") {
    alert("All fields are required!");
    return false;
  }
  if (!email.includes("@")) {
    alert("Invalid email address!");
    return false;
  }
  if (phone.length !== 10 || isNaN(phone)) {
    alert("Phone must be 10 digits!");
    return false;
  }
  return true;
}
</script>
</body>
</html>
