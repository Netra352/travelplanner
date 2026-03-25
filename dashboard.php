<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<link rel="stylesheet" href="style.css">

<style>

.dashboard{
width:350px;
margin:80px auto;
background:white;
padding:30px;
border-radius:8px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
text-align:center;
}

input, select{
width:100%;
padding:10px;
margin:10px 0;
}

button{
width:100%;
padding:10px;
background:#3498db;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}

h2{
text-align:center;
margin-top:40px;
}

</style>

</head>

<body>

<header>
<div class="container">

<h1>AI Travel Planner</h1>

<nav>
<a href="index.html">Home</a>
<a href="login.html">Login</a>
</nav>

</div>
</header>

<h2>Plan Your Trip</h2>

<div class="dashboard">

<form action="itinerary.html">

<label>Select Destination</label>

<select required>
<option value="">Choose Destination</option>
<option>Goa</option>
<option>Manali</option>
<option>Jaipur</option>
<option>Kerala</option>
</select>

<label>Enter Budget</label>
<input type="number" placeholder="Enter your budget">

<label>Number of Days</label>
<input type="number" placeholder="Enter travel days">

<button type="submit">Plan Trip</button>

</form>

</div>

</body>
</html>