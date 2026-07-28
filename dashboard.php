<?php

include 'config.php';

/* =========================================
   CHECK USER LOGIN
========================================= */

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();
}

/* =========================================
   GET USER ID
========================================= */

$user_id = $_SESSION['user_id'];

/* =========================================
   FETCH USER DATA
========================================= */

$sql =
"SELECT * FROM candidates WHERE id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $user_id);

$stmt->execute();

$result = $stmt->get_result();

/* =========================================
   CHECK USER EXISTS
========================================= */

if ($result->num_rows == 1) {

    $user = $result->fetch_assoc();

} else {

    session_destroy();

    header("Location: login.php");

    exit();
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

    <title>3D Dashboard</title>

    <style>

    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
    }

    body{

        font-family:'Poppins',sans-serif;

        background:
        linear-gradient(
        135deg,
        #141e30,
        #243b55
        );

        min-height:100vh;

        padding:20px;

        overflow-x:hidden;

        position:relative;
    }

    body::before,
    body::after{

        content:"";

        position:absolute;

        border-radius:50%;

        filter:blur(120px);

        z-index:0;
    }

    body::before{

        width:400px;
        height:400px;

        background:#00f7ff55;

        top:-150px;
        left:-100px;
    }

    body::after{

        width:450px;
        height:450px;

        background:#ff00ff44;

        bottom:-180px;
        right:-120px;
    }

    /* =========================================
       NAVBAR
    ========================================= */

    .navbar{

        width:90%;
        max-width:1100px;

        margin:auto auto 30px auto;

        background:
        rgba(255,255,255,0.10);

        backdrop-filter:blur(20px);

        border:
        1px solid rgba(255,255,255,0.15);

        padding:22px 35px;

        border-radius:25px;

        display:flex;

        justify-content:space-between;

        align-items:center;

        box-shadow:
        0 15px 40px rgba(0,0,0,0.35);

        position:relative;

        z-index:1;
    }

    .navbar h3{

        color:#fff;

        font-size:30px;

        font-weight:700;

        text-shadow:
        0 5px 15px rgba(0,0,0,0.4);
    }

    .navbar a{

        text-decoration:none;

        padding:14px 24px;

        border-radius:16px;

        color:#fff;

        font-size:17px;

        font-weight:600;

        background:
        linear-gradient(
        135deg,
        #ff512f,
        #dd2476
        );

        transition:0.4s;

        box-shadow:
        0 10px 25px rgba(221,36,118,0.4);
    }

    .navbar a:hover{

        transform:
        translateY(-4px);

        background:
        linear-gradient(
        135deg,
        #00c6ff,
        #0072ff
        );
    }

    /* =========================================
       CONTAINER
    ========================================= */

    .container{

        width:90%;
        max-width:1100px;

        margin:auto;

        background:
        rgba(255,255,255,0.10);

        backdrop-filter:blur(22px);

        border:
        1px solid rgba(255,255,255,0.18);

        border-radius:35px;

        padding:45px;

        box-shadow:
        0 20px 50px rgba(0,0,0,0.4);

        position:relative;

        z-index:1;
    }

    h2{

        text-align:center;

        color:#fff;

        font-size:46px;

        margin-bottom:35px;

        text-shadow:
        0 5px 15px rgba(0,0,0,0.5);
    }

    /* =========================================
       TABLE
    ========================================= */

    table{

        width:100%;

        border-collapse:collapse;

        overflow:hidden;

        border-radius:25px;
    }

    table tr{

        background:
        rgba(255,255,255,0.05);

        transition:0.4s;
    }

    table tr:hover{

        background:
        rgba(255,255,255,0.15);

        transform:scale(1.01);
    }

    table td{

        padding:20px;

        border:
        1px solid rgba(255,255,255,0.12);

        color:#fff;

        font-size:18px;
    }

    table td strong{

        color:#00e5ff;

        font-size:18px;
    }

    /* =========================================
       DOWNLOAD BUTTON
    ========================================= */

    .download-btn{

        display:inline-block;

        padding:12px 22px;

        border-radius:15px;

        text-decoration:none;

        color:#fff;

        background:
        linear-gradient(
        135deg,
        #00c853,
        #64dd17
        );

        transition:0.4s;

        box-shadow:
        0 10px 25px rgba(100,221,23,0.4);
    }

    .download-btn:hover{

        transform:
        translateY(-3px);

        background:
        linear-gradient(
        135deg,
        #ff00cc,
        #3333ff
        );
    }

    /* =========================================
       MOBILE
    ========================================= */

    @media(max-width:768px){

        .navbar{

            flex-direction:column;

            gap:15px;

            text-align:center;
        }

        .navbar h3{

            font-size:24px;
        }

        h2{

            font-size:34px;
        }

        table td{

            font-size:15px;

            padding:14px;
        }
    }

    </style>

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

    <h3>
        Welcome,
        <?php echo htmlspecialchars($user['fullname']); ?>
    </h3>

    <a href="logout.php">
        Logout
    </a>

</div>

<!-- DASHBOARD -->

<div class="container">

    <h2>User Dashboard</h2>

    <table>

        <tr>
            <td><strong>Full Name</strong></td>

            <td>
                <?php echo htmlspecialchars($user['fullname']); ?>
            </td>
        </tr>

        <tr>
            <td><strong>Email</strong></td>

            <td>
                <?php echo htmlspecialchars($user['email']); ?>
            </td>
        </tr>

        <tr>
            <td><strong>Mobile Number</strong></td>

            <td>
                <?php echo htmlspecialchars($user['mobile']); ?>
            </td>
        </tr>

        <tr>
            <td><strong>Gender</strong></td>

            <td>
                <?php echo htmlspecialchars($user['gender']); ?>
            </td>
        </tr>

        <tr>
            <td><strong>Skills</strong></td>

            <td>
                <?php echo htmlspecialchars($user['skills']); ?>
            </td>
        </tr>

        <tr>
            <td><strong>Qualification</strong></td>

            <td>
                <?php echo htmlspecialchars($user['qualification']); ?>
            </td>
        </tr>

        <tr>
            <td><strong>Address</strong></td>

            <td>
                <?php echo nl2br(htmlspecialchars($user['address'])); ?>
            </td>
        </tr>

        <tr>

            <td><strong>Resume File</strong></td>

            <td>

            <?php

            $resumePath =
            "uploads/" . $user['resume'];

            if(file_exists($resumePath)){

            ?>

                <a
                    class="download-btn"
                    href="<?php echo $resumePath; ?>"
                    download
                >
                    Download Resume
                </a>

            <?php

            } else {

                echo "Resume file not found";
            }

            ?>

            </td>

        </tr>

        <tr>

            <td>
                <strong>Registration Date</strong>
            </td>

            <td>

            <?php

            if(isset($user['created_at'])){

                echo date(
                    "d M Y, h:i A",
                    strtotime($user['created_at'])
                );

            } else {

                echo "Date not available";
            }

            ?>

            </td>

        </tr>

    </table>

</div>

</body>
</html>