<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <h2>Welcome In Register Page</h2>

    <form method="POST" action="register_logic.php">

        <label for="username">username: </label>
        <input id="username" type="text" name="username" placeholder="Username" required><br><br>
        
        <label for="password">password: </label>
        <input type="password" name="password" placeholder="Password" required><br><br>

        <button type="submit">Register</button>
       
    </form>
</body>
</html>
