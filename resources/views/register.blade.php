<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>IPMS Registration</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#ffffff,#ffffff,#ffffff);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.container{
    width:100%;
    max-width:700px;
    background:rgba(128, 0, 0, 0.8);
    backdrop-filter:blur(18px);
    border-radius:28px;
    padding:40px;
    color:white;
}

h2{
    text-align:center;
    margin-bottom:25px;
}

.grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.full{
    grid-column:span 2;
}

label{
    font-size:14px;
}

input, select{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    margin-top:6px;
    outline:none;
}

button{
    width:100%;
    padding:15px;
    margin-top:20px;
    border:none;
    border-radius:12px;
    color:white;
    font-weight:bold;
    cursor:pointer;
    background:linear-gradient(135deg,#8B0000,#A52A2A);
}

button:hover{
    opacity:0.9;
}

a{
    color:white;
    text-decoration:none;
}

.error{
    background:#ffdddd;
    color:#a10000;
    padding:10px;
    border-radius:10px;
    margin-bottom:15px;
    text-align:center;
}

.success{
    background:#ddffdd;
    color:#006100;
    padding:10px;
    border-radius:10px;
    margin-bottom:15px;
    text-align:center;
}

</style>

</head>

<body>

<div class="container">

<h2>Create Account</h2>

<!-- SUCCESS -->
@if(session('success'))
    <div class="success">
        {{ session('success') }}
    </div>
@endif

<!-- ERROR -->
@if($errors->any())
    <div class="error">
        {{ $errors->first() }}
    </div>
@endif

<!-- REGISTER FORM -->
<form method="POST" action="{{ url('/register') }}">
    @csrf

    <div class="grid">

        <div>
            <label>First Name</label>
            <input type="text" name="firstName" required>
        </div>

        <div>
            <label>Last Name</label>
            <input type="text" name="lastName" required>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div>
            <label>Phone</label>
            <input type="text" name="phone" required>
        </div>

        <div class="full">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div class="full">
            <label>Role</label>
            <select name="role" required>
                <option value="admin">Admin</option>
                <option value="hr">HR Personnel</option>
                <option value="director"> Director </option>
                <option value="faculty">Faculty</option>
                <option value="staff">Employee</option>
                <option value="supervisor">Supervisor</option>
                <option value="head">Department Head</option>
                <option value="dean">Dean</option>
                <option value="president">University President</option>
            </select>
        </div>

        <div class="full">
            <button type="submit">Register</button>
        </div>

    </div>

</form>

<br>

<center>
    <a href="{{ route('login') }}">
        Already have an account? Login
    </a>
</center>

</div>

</body>
</html>