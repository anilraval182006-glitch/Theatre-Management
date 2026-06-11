<!DOCTYPE html>
<html>
<head>
<title>Theater Login Page</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, Helvetica, sans-serif;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#000000,#2b0000);
}

.container{
width:900px;
height:550px;
background:#111;
border-radius:20px;
display:flex;
overflow:hidden;
box-shadow:0 20px 40px rgba(0,0,0,0.6);
}

/* LEFT SIDE */

.left{
width:50%;
padding:40px;
background:#000;
display:flex;
flex-direction:column;
justify-content:center;
color:white;
}

.logo{
font-weight:bold;
margin-bottom:20px;
border:1px solid red;
width:100px;
text-align:center;
padding:6px;
border-radius:20px;
color:red;
}

.left h2{
margin-bottom:5px;
color:white;
}

.left p{
color:#ccc;
margin-bottom:25px;
font-size:14px;
}

form{
margin-top:10px;
}

input{
width:100%;
padding:12px;
margin-bottom:15px;
border:none;
border-radius:25px;
background:#222;
padding-left:20px;
color:white;
outline:none;
}

input:focus{
border:1px solid red;
}

/* LOGIN BUTTON */

button{
width:100%;
padding:12px;
border:none;
border-radius:25px;
background:red;
color:white;
font-weight:bold;
cursor:pointer;
transition:0.3s;
}

button:hover{
background:#b30000;
}

/* SOCIAL BUTTONS */

.social{
display:flex;
gap:10px;
margin-top:15px;
}

.social button{
background:black;
border:1px solid red;
color:white;
}

/* BOTTOM */

.bottom{
margin-top:20px;
font-size:13px;
display:flex;
justify-content:space-between;
align-items:center;
color:#ccc;
}

/* REGISTER LINK */

.register{
margin-top:15px;
text-align:center;
}

.register a{
text-decoration:none;
color:white;
background:red;
padding:10px 20px;
border-radius:20px;
font-size:14px;
display:inline-block;
transition:0.3s;
}

.register a:hover{
background:#b30000;
}

/* RIGHT SIDE */

.right{
width:50%;
background:url('https://images.unsplash.com/photo-1503095396549-807759245b35') center/cover no-repeat;
}

</style>
</head>

<body>

<div class="container">

<div class="left">

<div class="logo">THEATER</div>

<h2>Login Form</h2>
<p>Sign in to continue</p>

<form action="login_process.php" method="post">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

</form>

<div class="social">
<button>Apple</button>
<button>Google</button>
</div>

<div class="bottom">
<span>Don't have an account?</span>
<span>Terms & Conditions</span>
</div>

<div class="register">
<a href="registration.php">Register Here</a>
</div>

</div>

<div class="right"></div>

</div>

</body>
</html>