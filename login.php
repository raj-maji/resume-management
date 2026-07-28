<?php
include 'config.php';

$message = "";

// Check Login Form Submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get Form Data
    $email = cleanInput($_POST['email']);
    $password = $_POST['password'];

    // Validation
    if (empty($email) || empty($password)) {

        $message = "All fields are required";

    } else {

        // Check Email
        $sql = "SELECT * FROM candidates WHERE email = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $result = $stmt->get_result();

        // User Found
        if ($result->num_rows == 1) {

            $user = $result->fetch_assoc();

            // Verify Password
            if (password_verify($password, $user['password'])) {

                // Session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['email'] = $user['email'];

                // Redirect
                header("Location: dashboard.php");
                exit();

            } else {

                $message = "Invalid Password";
            }

        } else {

            $message = "Email not registered";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>3D Login Page</title>

    <style>

        /* =========================================
           Google Font
        ========================================= */

        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        /* =========================================
           Reset
        ========================================= */

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        /* =========================================
           Body
        ========================================= */

        body{
            font-family:'Poppins', sans-serif;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:
            linear-gradient(135deg,#4facfe,#00f2fe);
            overflow:hidden;
            perspective:1200px;
            position:relative;
            padding:20px;
        }

        /* =========================================
           Background Effects
        ========================================= */

        body::before,
        body::after{
            content:"";
            position:absolute;
            border-radius:50%;
            filter:blur(80px);
            z-index:0;
        }

        body::before{
            width:320px;
            height:320px;
            background:#ffffff55;
            top:-100px;
            left:-100px;
        }

        body::after{
            width:350px;
            height:350px;
            background:#764ba255;
            bottom:-120px;
            right:-100px;
        }

        /* =========================================
           Container
        ========================================= */

        .container{
            width:100%;
            max-width:1000px;
            background:rgba(255,255,255,0.15);
            backdrop-filter:blur(15px);
            border:1px solid rgba(255,255,255,0.25);
            padding:45px;
            border-radius:28px;
            box-shadow:
            0 15px 35px rgba(0,0,0,0.25),
            inset 0 0 15px rgba(255,255,255,0.2);
            animation:float 4s ease-in-out infinite;
            position:relative;
            z-index:1;
        }

        /* =========================================
           Floating Animation
        ========================================= */

        @keyframes float{

            0%{
                transform:
                translateY(0px)
                rotateX(8deg)
                rotateY(-8deg);
            }

            50%{
                transform:
                translateY(-10px)
                rotateX(5deg)
                rotateY(5deg);
            }

            100%{
                transform:
                translateY(0px)
                rotateX(8deg)
                rotateY(-8deg);
            }
        }

        /* =========================================
           Heading
        ========================================= */

        h2{
            text-align:center;
            margin-bottom:35px;
            color:#fff;
            font-size:70px;
            font-weight:700;
            text-shadow:0 4px 10px rgba(0,0,0,0.3);
        }

        /* =========================================
           Labels
        ========================================= */

        label{
            display:block;
            margin-bottom:10px;
            color:#fff;
            font-size:40px;
            font-weight:600;
        }

        /* =========================================
           Input Fields
        ========================================= */

        input{
            width:100%;
            padding:18px 20px;
            margin-bottom:22px;
            border:none;
            outline:none;
            border-radius:14px;
            background:rgba(255,255,255,0.2);
            color:#fff;
            font-size:18px;
            box-shadow:
            inset 2px 2px 5px rgba(255,255,255,0.15),
            inset -2px -2px 5px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        /* Placeholder */

        input::placeholder{
            color:#f1f1f1;
            font-size:17px;
        }

        /* Focus */

        input:focus{
            background:rgba(255,255,255,0.3);
            box-shadow:
            0 0 15px rgba(255,255,255,0.5),
            inset 2px 2px 5px rgba(255,255,255,0.2);
        }

        /* =========================================
           Button
        ========================================= */

        button{
            width:100%;
            padding:18px;
            border:none;
            border-radius:14px;
            background:
            linear-gradient(135deg,#ffffff,#dfe9f3);
            color:#333;
            font-size:25px;
            font-weight:700;
            cursor:pointer;
            transition:0.4s;
            box-shadow:
            0 8px 20px rgba(0,0,0,0.2);
        }

        /* Hover */

        button:hover{
            transform:
            translateY(-4px)
            scale(1.02);

            box-shadow:
            0 14px 28px rgba(0,0,0,0.35);
        }

        /* =========================================
           Error Message
        ========================================= */

        .fail{
            background:rgba(255,0,0,0.15);
            border:1px solid rgba(255,0,0,0.3);
            color:#fff;
            padding:16px;
            border-radius:14px;
            margin-bottom:20px;
            text-align:center;
            backdrop-filter:blur(5px);
            font-size:18px;
            font-weight:600;
        }

        /* =========================================
           Register Link
        ========================================= */

        .register-link{
            text-align:center;
            margin-top:25px;
            color:#fff;
            font-size:28px;
        }

        .register-link a{
            color:#fff;
            font-size:19px;
            font-weight:700;
            text-decoration:none;
            position:relative;
        }

        /* Underline Animation */

        .register-link a::after{
            content:"";
            position:absolute;
            left:0;
            bottom:-3px;
            width:0%;
            height:2px;
            background:#fff;
            transition:0.3s;
        }

        .register-link a:hover::after{
            width:100%;
        }

        /* =========================================
           Responsive
        ========================================= */

        @media(max-width:600px){

            .container{
                padding:30px;
            }

            h2{
                font-size:34px;
            }

            label{
                font-size:18px;
            }

            input{
                font-size:16px;
                padding:15px;
            }

            button{
                font-size:18px;
                padding:15px;
            }

            .register-link{
                font-size:16px;
            }
        }

    </style>

</head>

<body>

    <div class="container">

        <h2>User Login</h2>

        <!-- Error Message -->

        <?php
        if($message != ""){
            echo "<div class='fail'>$message</div>";
        }
        ?>

        <!-- Login Form -->

        <form method="POST">

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                placeholder="Enter Your Email"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Enter Your Password"
                required
            >

            <button type="submit">
                Login
            </button>

        </form>

        <!-- Register Link -->

        <div class="register-link">

            New User?
            <a href="index.php">
                Register Here
            </a>

        </div>

    </div>

</body>
</html>