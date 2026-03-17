<!DOCTYPE html>
<html>
<head>
   <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    <title>Dashboard Admin</title>
    <style>
        body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;    
            height: 100vh;        
            margin: 0;
            font-family: Arial, sans-serif;
        }
        h1 {
            font-size: 2em;
            margin: 0;
        }
        p {
         font-size: 0.9em;
         margin-top: 8px;
        }
    
li:has(.logout-btn) {
  list-style: none;
}
</style>

<style>
.logout-btn {
  border: 1px solid red;
  padding: 6px 10px;
  border-radius: 4px;
  background: red;
  color: white;
  text-decoration: none;
  display: inline-block;
  list-style: none;
  position: absolute;
  top: 50%;
  left: 50%;
  margin: 105px auto;
  transform: translate(-50%, -50%);
}

li:has(.logout-btn) {
  list-style: none;
}
</style>

<style>
        body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;    
            height: 100vh;        
            margin: 0;
            font-family: Arial, sans-serif;
        }
        h1 {
            font-size: 2em;
            margin: 0;
        }
        p {
         font-size: 0.9em;
         margin-top: 8px;
        }
    
li:has(.table-btn) {
  list-style: none;
}
</style>

<style>
.table-btn {
  border: 1px solid red;
  padding: 6px 10px;
  border-radius: 4px;
  background: red;
  color: white;
  text-decoration: none;
  display: inline-block;
  list-style: none;
  position: absolute;
  top: 50%;
  left: 50%;
  margin: 35px auto;
  transform: translate(-50%, -50%);
}

li:has(.table-btn) {
  list-style: none;
}
</style>

<style>
.panel-btn {
  border: 1px solid red;
  padding: 6px 10px;
  border-radius: 4px;
  background: red;
  color: white;
  text-decoration: none;
  display: inline-block;
  list-style: none;
  position: absolute;
  top: 50%;
  left: 50%;
  margin: 70px auto;
  transform: translate(-50%, -50%);
}

li:has(.panel-btn) {
  list-style: none;
}
</style>

</head>
<body>
    <?php
    session_start();
    if (!isset($_SESSION['username'])) {
        header("Location: ../login.php");
        exit();
    }
    ?>
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> you are an Administrator!</h1>
    <p>Check the database below!</p>
    <ul>
        <li>
				<a href="tableadmin.php" class="table table-btn">
					<i class='bx  bx-table-rows'  ></i> 
					<span class="text">Database</span>
				</a>
			</li>
    </ul>
    <ul>
        <li>
				<a href="tableoperator.php" class="table panel-btn">
					<i class='bx  bx-table-rows'  ></i> 
					<span class="text">Operator Panel</span>
				</a>
			</li>
    </ul>
    <ul>
        <li>
				<a href="Index.html" class="logout logout-btn">
					<i class='bxr  bxs-door'  ></i> 
					<span class="text">Logout</span>
				</a>
			</li>
    </ul>
</body>
</html>