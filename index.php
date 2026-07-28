<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>3D Resume Registration Form</title>

    <style>

    /* =========================================
       GOOGLE FONT
    ========================================= */

    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    /* =========================================
       RESET
    ========================================= */

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
    }

    /* =========================================
       BODY
    ========================================= */

    body{
        margin:0;
        padding:20px;

        font-family:'Poppins',sans-serif;

        background:
        linear-gradient(
        135deg,
        #141e30,
        #243b55
        );

        min-height:100vh;

        display:flex;
        justify-content:center;
        align-items:center;

        overflow-x:hidden;
        perspective:1200px;

        position:relative;
    }

    /* =========================================
       BACKGROUND GLOW
    ========================================= */

    body::before,
    body::after{
        content:"";
        position:absolute;
        border-radius:50%;
        filter:blur(100px);
        z-index:0;
    }

    body::before{
        width:350px;
        height:350px;
        background:#00c6ff55;
        top:-120px;
        left:-120px;
    }

    body::after{
        width:400px;
        height:400px;
        background:#ff00cc44;
        bottom:-150px;
        right:-150px;
    }

    /* =========================================
       MAIN CONTAINER
    ========================================= */

    .container{

        width:90%;
        max-width:760px;

        background:
        rgba(255,255,255,0.12);

        backdrop-filter:blur(18px);

        border:
        1px solid rgba(255,255,255,0.15);

        padding:40px;

        border-radius:30px;

        box-shadow:
        0 15px 35px rgba(0,0,0,0.35);

        animation:
        floating 5s ease-in-out infinite;

        position:relative;
        z-index:1;
    }

    /* =========================================
       FLOATING ANIMATION
    ========================================= */

    @keyframes floating{

        0%{
            transform:
            translateY(0px)
            rotateX(5deg)
            rotateY(-5deg);
        }

        50%{
            transform:
            translateY(-10px)
            rotateX(2deg)
            rotateY(2deg);
        }

        100%{
            transform:
            translateY(0px)
            rotateX(5deg)
            rotateY(-5deg);
        }
    }

    /* =========================================
       HEADING
    ========================================= */

    h2{
        text-align:center;
        margin-bottom:30px;

        color:#ffffff;

        font-size:42px;
        font-weight:700;

        text-shadow:
        0 4px 10px rgba(0,0,0,0.4);
    }

    /* =========================================
       LABELS
    ========================================= */

    label{
        display:block;
        margin-bottom:10px;

        color:#ffffff;

        font-size:18px;
        font-weight:600;
    }

    /* =========================================
       INPUTS
    ========================================= */

    input,
    select,
    textarea{

        width:100%;

        padding:16px 18px;

        margin-top:5px;
        margin-bottom:18px;

        border:none;
        outline:none;

        border-radius:16px;

        background:
        rgba(255,255,255,0.15);

        color:#ffffff;

        font-size:16px;

        transition:0.3s;

        box-shadow:
        inset 2px 2px 5px rgba(255,255,255,0.1),
        inset -2px -2px 5px rgba(0,0,0,0.2);
    }

    /* =========================================
       PLACEHOLDER
    ========================================= */

    input::placeholder,
    textarea::placeholder{
        color:#dddddd;
    }

    /* =========================================
       FOCUS EFFECT
    ========================================= */

    input:focus,
    select:focus,
    textarea:focus{

        background:
        rgba(255,255,255,0.22);

        box-shadow:
        0 0 15px rgba(0,198,255,0.6);
    }

    /* =========================================
       SELECT OPTION
    ========================================= */

    select option{
        color:#000;
    }

    /* =========================================
       TEXTAREA
    ========================================= */

    textarea{
        resize:none;
    }

    /* =========================================
       RADIO & CHECKBOX
    ========================================= */

    .radio-group,
    .checkbox-group{
        margin-bottom:18px;
        color:#fff;
        font-size:17px;
    }

    .radio-group input,
    .checkbox-group input{
        width:auto;
        margin-right:6px;
        cursor:pointer;
    }

    /* =========================================
       BUTTON
    ========================================= */

    button{

        width:100%;

        background:
        linear-gradient(
        135deg,
        #00c6ff,
        #0072ff
        );

        color:#fff;

        border:none;

        padding:18px;

        border-radius:18px;

        font-size:22px;
        font-weight:700;

        cursor:pointer;

        transition:0.4s;

        box-shadow:
        0 10px 25px rgba(0,114,255,0.4);
    }

    /* =========================================
       BUTTON HOVER
    ========================================= */

    button:hover{

        transform:
        translateY(-4px)
        scale(1.02);

        background:
        linear-gradient(
        135deg,
        #ff00cc,
        #3333ff
        );

        box-shadow:
        0 15px 30px rgba(255,0,204,0.4);
    }

    /* =========================================
       ERROR MESSAGES
    ========================================= */

    .error{

        background:
        rgba(255,0,0,0.12);

        color:#ffb3b3;

        padding:10px 14px;

        border-radius:12px;

        margin-top:-10px;
        margin-bottom:14px;

        font-size:14px;
    }

    /* =========================================
       LOGIN LINK
    ========================================= */

    .login-link{
        text-align:center;
        margin-top:20px;
        color:#fff;
        font-size:17px;
    }

    .login-link a{
        color:#00c6ff;
        text-decoration:none;
        font-weight:700;
    }

    .login-link a:hover{
        color:#ff00cc;
    }

    /* =========================================
       FILE UPLOAD
    ========================================= */

    input[type="file"]{
        padding:14px;
        cursor:pointer;
    }

    /* =========================================
       RESPONSIVE
    ========================================= */

    @media(max-width:768px){

        .container{
            width:95%;
            padding:28px;
        }

        h2{
            font-size:32px;
        }

        input,
        select,
        textarea{
            font-size:15px;
            padding:14px;
        }

        button{
            font-size:18px;
            padding:15px;
        }
    }

    @media(max-width:480px){

        body{
            padding:12px;
        }

        .container{
            padding:20px;
            border-radius:22px;
        }

        h2{
            font-size:26px;
        }

        label{
            font-size:16px;
        }

        button{
            font-size:16px;
        }
    }

    </style>

</head>

<body>

<div class="container">

    <h2>Resume Registration Form</h2>

    <form
        action="register.php"
        method="POST"
        enctype="multipart/form-data"
        onsubmit="return validateForm()"
    >

        <!-- Full Name -->

        <label>Full Name</label>

        <input
            type="text"
            name="fullname"
            id="fullname"
            placeholder="Enter Full Name"
        >

        <div class="error" id="nameError"></div>

        <!-- Email -->

        <label>Email Address</label>

        <input
            type="email"
            name="email"
            id="email"
            placeholder="Enter Email Address"
        >

        <div class="error" id="emailError"></div>

        <!-- Mobile -->

        <label>Mobile Number</label>

        <input
            type="text"
            name="mobile"
            id="mobile"
            placeholder="Enter 10 Digit Mobile Number"
        >

        <div class="error" id="mobileError"></div>

        <!-- Password -->

        <label>Password</label>

        <input
            type="password"
            name="password"
            id="password"
            placeholder="Enter Password"
        >

        <div class="error" id="passwordError"></div>

        <!-- Confirm Password -->

        <label>Confirm Password</label>

        <input
            type="password"
            id="confirmPassword"
            placeholder="Confirm Password"
        >

        <div class="error" id="confirmError"></div>

        <!-- Gender -->

        <label>Gender</label>

        <div class="radio-group">

            <input
                type="radio"
                name="gender"
                value="Male"
            > Male

            <input
                type="radio"
                name="gender"
                value="Female"
            > Female

            <input
                type="radio"
                name="gender"
                value="Other"
            > Other

        </div>

        <div class="error" id="genderError"></div>

        <!-- Skills -->

        <label>Skills</label>

        <div class="checkbox-group">

            <input type="checkbox" name="skills[]" value="HTML"> HTML

            <input type="checkbox" name="skills[]" value="CSS"> CSS

            <input type="checkbox" name="skills[]" value="JavaScript"> JavaScript

            <input type="checkbox" name="skills[]" value="PHP"> PHP

            <input type="checkbox" name="skills[]" value="MySQL"> MySQL

        </div>

        <div class="error" id="skillsError"></div>

        <!-- Qualification -->

        <label>Qualification</label>

        <select name="qualification" id="qualification">

            <option value="">
                Select Qualification
            </option>

            <option value="BCA">BCA</option>

            <option value="MCA">MCA</option>

            <option value="B.Tech">B.Tech</option>

            <option value="M.Tech">M.Tech</option>

        </select>

        <div class="error" id="qualificationError"></div>

        <!-- Address -->

        <label>Address</label>

        <textarea
            name="address"
            id="address"
            rows="4"
            placeholder="Enter Address"
        ></textarea>

        <div class="error" id="addressError"></div>

        <!-- Resume Upload -->

        <label>Upload Resume</label>

        <input
            type="file"
            name="resume"
            id="resume"
        >

        <div class="error" id="resumeError"></div>

        <!-- Terms -->

        <div class="checkbox-group">

            <input
                type="checkbox"
                id="terms"
            >

            I Accept Terms & Conditions

        </div>

        <div class="error" id="termsError"></div>

        <!-- Submit -->

        <button type="submit">
            Register Now
        </button>

    </form>

    <!-- Login Link -->

    <div class="login-link">

        Already Registered?
        <a href="login.php">
            Login Here
        </a>

    </div>

</div>

<script>

function validateForm(){

    let valid = true;

    let errors =
    document.querySelectorAll('.error');

    errors.forEach(function(error){

        error.innerHTML = '';

    });

    let fullname =
    document.getElementById('fullname').value.trim();

    let email =
    document.getElementById('email').value.trim();

    let mobile =
    document.getElementById('mobile').value.trim();

    let password =
    document.getElementById('password').value;

    let confirmPassword =
    document.getElementById('confirmPassword').value;

    let qualification =
    document.getElementById('qualification').value;

    let address =
    document.getElementById('address').value.trim();

    let resume =
    document.getElementById('resume').value;

    let terms =
    document.getElementById('terms').checked;

    // Name

    if(fullname.length < 3){

        document.getElementById('nameError').innerHTML =
        'Name must be at least 3 characters';

        valid = false;
    }

    // Email

    let emailPattern =
    /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

    if(!emailPattern.test(email)){

        document.getElementById('emailError').innerHTML =
        'Enter valid email address';

        valid = false;
    }

    // Mobile

    let mobilePattern =
    /^[0-9]{10}$/;

    if(!mobilePattern.test(mobile)){

        document.getElementById('mobileError').innerHTML =
        'Enter valid 10 digit mobile number';

        valid = false;
    }

    // Password

    let strongPassword =
    /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;

    if(!strongPassword.test(password)){

        document.getElementById('passwordError').innerHTML =
        'Password must contain uppercase, lowercase, number and 8 characters';

        valid = false;
    }

    // Confirm Password

    if(password !== confirmPassword){

        document.getElementById('confirmError').innerHTML =
        'Passwords do not match';

        valid = false;
    }

    // Gender

    let gender =
    document.querySelector('input[name="gender"]:checked');

    if(!gender){

        document.getElementById('genderError').innerHTML =
        'Select gender';

        valid = false;
    }

    // Skills

    let skills =
    document.querySelectorAll('input[name="skills[]"]:checked');

    if(skills.length < 2){

        document.getElementById('skillsError').innerHTML =
        'Select at least 2 skills';

        valid = false;
    }

    // Qualification

    if(qualification == ''){

        document.getElementById('qualificationError').innerHTML =
        'Select qualification';

        valid = false;
    }

    // Address

    if(address.length < 10){

        document.getElementById('addressError').innerHTML =
        'Address must be at least 10 characters';

        valid = false;
    }

    // Resume

    if(resume == ''){

        document.getElementById('resumeError').innerHTML =
        'Upload resume';

        valid = false;
    }

    // Terms

    if(!terms){

        document.getElementById('termsError').innerHTML =
        'Accept Terms & Conditions';

        valid = false;
    }

    return valid;
}

</script>

</body>
</html>