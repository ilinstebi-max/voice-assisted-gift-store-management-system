```php
<?php
include "config/db.php";

$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html>

<head>

<title>Customers</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body{
margin:0;
font-family:'Poppins',sans-serif;
background:linear-gradient(120deg,#89f7fe,#66a6ff);
}

/* HEADER */

.header{
background:white;
padding:20px;
text-align:center;
box-shadow:0 5px 10px rgba(0,0,0,0.1);
}

.header h2{
margin:0;
}

/* CONTAINER */

.container{
width:80%;
margin:40px auto;
background:white;
padding:30px;
border-radius:15px;
box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

/* TABLE */

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th{
background:#667eea;
color:white;
padding:12px;
}

td{
padding:12px;
border-bottom:1px solid #eee;
text-align:center;
}

tr:hover{
background:#f4f6fb;
}

/* BUTTON */

.back{
display:inline-block;
margin-top:20px;
padding:10px 18px;
background:#ff5a3c;
color:white;
text-decoration:none;
border-radius:20px;
}

</style>

</head>

<body>

<div class="header">

<h2>👥 Customers List</h2>

</div>


<div class="container">

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
</tr>

<?php } ?>

</table>

<a href="dashboard.php" class="back">⬅ Back to Dashboard</a>

</div>
<script src="voice/voice.js"></script>
<script>
window.onload = function(){
    speak("Welcome to Stebi's Gift World");
    setTimeout(()=>{
        startVoice();
    },2000);
}
</script>

</body>

</html>
```
