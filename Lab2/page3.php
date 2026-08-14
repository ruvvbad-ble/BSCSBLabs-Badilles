<?php
$title = "Contacts";
$header = "Contact Me";

$email = "s2201468@usls.edu.ph";
$github = "ruvvbad-ble";
$facebook = "Rubylin Badilles";
$contact = "09940471017";
?>

<!DOCTYPE html>
<html>
    <head>
        <title><?php echo $title; ?></title>
    </head>

    <body>
        <center>

            <a href="page1.php">Home</a>
            &nbsp;&nbsp;&nbsp;
            <a href="page2.php">My Projects</a>

            <h1><?php echo $header; ?></h1>

            <p>
                You can find my contact information below. You can also
                visit my GitHub and Facebook to see more about me and
                my work.
            </p>

            <img src="Contact.jpeg" alt="Contact Me" width="300">

            <p>
                Email: <?php echo $email; ?><br>
                GitHub: <?php echo $github; ?><br>
                Facebook: <?php echo $facebook; ?><br>
                Contact Number: <?php echo $contact; ?>
            </p>

        </center>
    </body>
</html>