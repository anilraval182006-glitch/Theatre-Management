<!DOCTYPE html>
<html>
<head>
<title>Theater Registration Form</title>

<style>

body{
margin:0;
font-family: Arial, Helvetica, sans-serif;
background-image:url("https://images.unsplash.com/photo-1503095396549-807759245b35");
background-size:cover;
background-position:center;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.container{
width:420px;
background:rgba(0,0,0,0.75);
padding:35px;
color:white;
border-radius:8px;
box-shadow:0 0 15px rgba(0,0,0,0.6);
}

h2{
text-align:center;
margin-bottom:25px;
}

label{
display:block;
margin-top:10px;
font-size:14px;
}

input,select{
width:100%;
padding:10px;
margin-top:5px;
margin-bottom:12px;
border:none;
border-radius:4px;
outline:none;
}

.gender{
display:flex;
gap:20px;
margin-top:8px;
margin-bottom:15px;
}

.gender label{
display:flex;
align-items:center;
gap:5px;
}

button{
width:100%;
padding:12px;
background:transparent;
border:2px solid white;
color:white;
font-size:16px;
cursor:pointer;
border-radius:4px;
transition:0.3s;
}

button:hover{
background:white;
color:black;
}

.login-link{
text-align:center;
margin-top:15px;
}

.login-link a{
color:white;
text-decoration:none;
font-size:14px;
}

.login-link a:hover{
text-decoration:underline;
}

</style>

</head>

<body>

<div class="container">

<h2>Theater Registration Form</h2>

<form action="insert.php" method="post">

<label>Full Name</label>
<input type="text" name="fullname" placeholder="Enter Full Name" required>

<label>Username</label>
<input type="text" name="username" placeholder="Enter Username" required>

<label>Password</label>
<input type="password" name="password" placeholder="Enter Password" required>

<label>Email</label>
<input type="email" name="email" placeholder="Enter Email" required>

<label>Phone Number</label>
<input type="tel" name="phone" placeholder="Enter Phone Number" required>

<label>Gender</label>
<div class="gender">
<label><input type="radio" name="gender" value="Male" required> Male</label>
<label><input type="radio" name="gender" value="Female"> Female</label>
</div>

<label>Select Favorite Play</label>
<select name="play">
<option value="">Select</option>
<option value="Hamlet">Hamlet</option>
<option value="Macbeth">Macbeth</option>
<option value="Romeo & Juliet">Romeo & Juliet</option>
</select>

<button type="submit" name="register">REGISTER</button>

</form>

<div class="login-link">
<a href="login.php">Already Registered? Login Here</a>
</div>

</div>

</body>
</html>