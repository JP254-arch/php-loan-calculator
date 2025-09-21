<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form PHP</title>
</head>
<body>
    register form

    <form action="process.php" method="post">
        <label for="username">user name:</labe>
        <input type="text" name="name" id="username">

         <label for="email">email:</labe>
        <input type="text" name="email" id="email">

        <button type="submit">Submit</button>
    </form>

</body>
</html>