<?php

    if(isset($_GET["set_theme"])) {
        setcookie("user_theme",$_GET["set_theme"],time()+(24 * 60 * 60),"/");
        header("location: theme.php");
        exit();
    }

    if(isset($_COOKIE["user_theme"])) {
        if($_COOKIE["user_theme"] == "light") {
            $bg_class = "bg-light text-dark";
            $current_theme = "Light";
        }elseif($_COOKIE["user_theme"] == "dark") {
            $bg_class = "bg-dark text-light";
            $current_theme = "Dark";
        }
    }else {
        $bg_class = "bg-light text-dark";
        $current_theme = "Light";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body class="<?php echo $bg_class; ?>">
    <div class="container text-center">
        <h2>Cookie Theme example</h2>
        <p>Current theme: <strong><?php echo $current_theme; ?></strong></p>

        <a href="theme.php?set_theme=light" class="btn btn-secondary">Light Mode</a>
        <a href="theme.php?set_theme=dark" class="btn btn-dark">Dark Mode</a>
    </div>
</body>
</html>