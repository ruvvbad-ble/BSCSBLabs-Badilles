<?php
$title = "My Projects";
$header = "My Projects";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
</head>
<body>

    <center>

        <a href="page1.php">Home</a>
        &nbsp;&nbsp;&nbsp;
        <a href="page3.php">Contacts</a>

        <br><br><br>

        <h1><?php echo $header; ?></h1>

        <p>
            This page showcases some of the projects I have worked on as a
            Computer Science student. These projects allowed me to practice
            programming, game development, artificial intelligence, and
            web development.
        </p>

        <br>

        <table align="center" border="1" cellpadding="15">
            <tr>

                <td>
                    <center>
                        <h2>Project 1</h2>
                        <h3>School's Out</h3>

                        <p>
                            Developed a 2D pixel adventure game using Unity.
                            <br><br>
                            Designed game assets and implemented gameplay
                            mechanics in C#.
                        </p>
                        <img src="Project1.png" alt="My Projects" width="300">
                    </center>
                </td>

                <td>
                    <center>
                        <h2>Project 2</h2>
                        <h3>AI Research Proposal</h3>

                        <p>
                            Proposed an AI-powered system to guide users
                            through the research process.
                        </p>
                        <img src="Project2.png" alt="My Projects" width="300">

                    </center>
                </td>

                <td>
                    <center>
                        <h2>Project 3</h2>
                        <h3>ContinuGov</h3>

                        <p>
                            Developed an offline-first web application prototype.
                            <br><br>
                            Built UI components and collaborated using
                            Git and GitHub.
                        </p>
                        <img src="Project3.jpeg" alt="My Projects" width="300">
                    </center>
                </td>

            </tr>
        </table>

        <br><br>

    </center>
</body>
</html>