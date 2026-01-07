<?php
include "db_conn.php";

if (isset($_POST['submit'])) {

    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name  = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $gender     = mysqli_real_escape_string($conn, $_POST['gender']);

    $sql = "INSERT INTO crud (first_name, last_name, email, gender)
            VALUES ('$first_name', '$last_name', '$email', '$gender')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?msg=Utilisateur ajouté avec succès");
        exit();
    } else {
        echo "Erreur : " . mysqli_error($conn);
    }
}
?>
<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

     <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
     rel="stylesheet" 
     integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous">

     <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
     integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
      crossorigin="anonymous" referrerpolicy="no-referrer" />

    <title>PHP CRUD Application</title>
</head>
<body>
    <nav class="navbar navbar-light justify-content-center fs-3 mb-5"
        style="background-color: #00ff5573;">
        PHP Complete CRUD Application
    </nav>
    <div class="container">
        <div class="text-center mb-4">
            <h3>Add New User</h3>
            <p class="text-muted">Complete the form below to add a new user</p>
        </div>

        <div class="container d-flex justify-content-center">
            <form action="" method="post" style="width:50vw; min-width:300px;">
                <div class="row mb-3">
                    <div class="col">
                        <label class="form-label">First Name:</label>
                        <input type="text" class="form-control" name="first_name"
                         placeholder="Aminata">
                    </div>

                    <div class="col">
                        <label class="form-label">Last Name:</label>
                        <input type="text" class="form-control" name="last_name"
                         placeholder="Ndiaye">
                    </div>

                     <div class="mb-3">
                        <label class="form-label">Email:</label>
                        <input type="email" class="form-control" name="email"
                         placeholder="aminatandiaye@gmail.com">
                    </div>
                    <div class="mb-3">
                    <label>Gender:</label>
                    <input type="radio" class="form-check-input" name="gender" 
                    id="male" value="male">
                    <label for="male" class="form-input-label">Male</label>

                     <input type="radio" class="form-check-input" name="gender" 
                    id="female" value="female">
                    <label for="female" class="form-input-label">Female</label>
                    <div>
                        <button type="submit" class="btn btn-success" name="submit">Save</button>
                        <a href="index.php" class="btn btn-danger">Cancel</a>
                </div>
                </form>
            </div> 
        </div> 
    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-HwwvtgBNo3bZJJLYd8o9W6Givz1Gtf1N0YGVKV5q+6dH2nQ7l0kz7ZE0kzN3h1N" 
    crossorigin="anonymous"></script>
	
</body>
  </html>  