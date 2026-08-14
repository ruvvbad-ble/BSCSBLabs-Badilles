<?php
$title = "My Projects";
$header = "My Projects";

$project1 = "School's Out";
$project2 = "AI Research Proposal";
$project3 = "ContinuGov";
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
            <a href="page3.php">Contacts</a>

            <h1><?php echo $header; ?></h1>

            <p>
                These are some of the projects that I have worked on as a
                Computer Science student. I worked on different projects
                involving games, AI, and web development.
            </p>

            <table border="1" cellpadding="10">
                <tr>
                    <td>
                        <h2>Project 1</h2>
                        <h3><?php echo $project1; ?></h3>

                        <p>
                            This is a 2D pixel adventure game that I made
                            using Unity and C#.
                        </p>

                        <img src="Project1.png" alt="School's Out" width="250">
                    </td>

                    <td>
                        <h2>Project 2</h2>
                        <h3><?php echo $project2; ?></h3>

                        <p>
                            This project is an AI research proposal that
                            focuses on using AI to help with research.
                        </p>

                        <img src="Project2.png" alt="AI Research Proposal" width="250">
                    </td>

                    <td>
                        <h2>Project 3</h2>
                        <h3><?php echo $project3; ?></h3>

                        <p>
                            This is an offline-first web application project.
                            I worked on the interface and used GitHub for
                            collaboration.
                        </p>

                        <img src="Project3.jpeg" alt="ContinuGov" width="250">
                    </td>
                </tr>
            </table>

        </center>
    </body>
</html>