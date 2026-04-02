<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .card {
            border-radius: 15px;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.9);
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        h2 {
            font-weight: bold;
            color: #333;
        }

        label {
            font-weight: 500;
        }

        .btn-primary {
            background-color: #667eea;
            border: none;
        }

        .btn-primary:hover {
            background-color: #5a67d8;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">🎓 Student Management System</span>
        <a href="view.php" class="btn btn-light">View Records</a>
    </div>
</nav>

<!-- Form -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4">

                <h2 class="text-center mb-4">Student Registration</h2>

                <form method="POST" action="insert.php" onsubmit="return validateForm()">
                    
                    <div class="mb-3">
                        <label>First Name</label>
                        <input type="text" name="fname" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Last Name</label>
                        <input type="text" name="lname" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Roll No</label>
                        <input type="text" name="roll" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="pass" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Contact</label>
                        <input type="text" name="contact" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Submit</button>
                </form>

            </div>
        </div>
    </div>
</div>

<!-- Validation -->
<script>
function validateForm() {
    let fname = document.forms[0]["fname"].value;
    let roll = document.forms[0]["roll"].value;
    let contact = document.forms[0]["contact"].value;

    if (fname == "" || roll == "") {
        alert("Fields cannot be empty!");
        return false;
    }

    if (contact.length != 10 || isNaN(contact)) {
        alert("Enter valid 10-digit contact number");
        return false;
    }

    return true;
}
</script>

</body>
</html>