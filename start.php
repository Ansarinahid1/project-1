<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration & Login</title>
</head>
<link rel="stylesheet" href="makesyle.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

<body class="start">
    <script>
        window.addEventListener("load", () => {
            setTimeout(() => {
                document.body.classList.add("change-bg0");
            }, 2000);
        });
    </script>
    <!-- i make this for registration/sign Up -->
    <div class="mainone" id="signup" style="display: none;">
        <div class="heading">
            <h1 class="tit0">Sign Up</h1>
        </div>
        <form method="post" action="form.php">
        <div class="fields">
        <i class="fas fa-user"></i><input type="text" name="fname" id="fname" placeholder="Enter First Name" required>
        <label for="fname">First Name</label>
        </div>

        <div class="fields">
        <i class="fas fa-user"></i><input type="text" name="lname" id="lname" placeholder="Enter Last Name" required>
        <label for="lname">Last Name</label>
        </div>

        <div class="fields">
        <i class="fas fa-envelope"></i><input type="email" name="email" id="email" placeholder="Enter Email" required>
        <label for="email">Email</label>
        </div>

        <div class="fields">
        <i class="fas fa-lock"></i><input type="password" name="password" id="password" placeholder="Enter Password" required>
        <label for="password">Password</label>
        </div>

        <div class="fields">
        <input type="submit" class="btn-submit" value="Sign Up" name="signup">
        </div>
        
        <div class="or">
            <p>-------OR------------</p>
        </div>

        <div class="option-gf">
            <i class="fab fa-google"></i>
            <i class="fab fa-facebook"></i>
        </div>
        <div class="account1">
            <p>Already Have Account</p>
            <button type="button" id="loginbtn">Login</button>
        </div>
        </form>
        </div>
    <!-- i make this for login/sign in -->
         <div class="mainone" id="login">
        <div class="heading">
            <h1 class="tit0">Login / Sign In</h1>
        </div>
        <form method="post" action="form.php">
        <div class="fields">
        <i class="fas fa-envelope"></i><input type="email" name="email" id="email" placeholder="Enter Email">
        <label for="email">Email</label>
        </div>

        <div class="fields">
        <i class="fas fa-lock"></i><input type="password" name="password" id="password" placeholder="Enter Password">
        <label for="password">Password</label>
        </div>

        <div class="fields">
            <p>
                <a href="#">Recover Password</a>
            </p>
        </div>
        <div class="fields">
        <input type="submit" class="btn-submit" value="Login" name="Login">
        </div>
        
        <div class="or">
            <p>-------OR------------</p>
        </div>

        <div class="option-gf">
            <i class="fab fa-google"></i>
            <i class="fab fa-facebook"></i>
        </div>
        <div class="account1">
            <p>Don't Have Acoount ?</p>
            <button type="button" id="SignUpbtn">Registration</button>
        </div>
        </form>
        </div>
    <script src="complax.js"></script>
</body>
</html>