<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Teacher Problem Status</title>

    <link rel="stylesheet" href="CSS.css">

</head>


<body>


<header>

    <img src="assets/uni-care-logo.jpeg" alt="Uni Care" style="width:180px;height:auto;display:block;margin:0 auto 12px;">
<h1>Teacher Problem Status</h1>

    <nav>

        <a href="teacher_home.php">
            Home
        </a>

        <a href="teacher_complaint.php">
            Report a Problem
        </a>

        <a href="teacher_status.php">
            Problem Status
        </a>

        <a href="campus_map.php">
            RVU Campus Map
        </a>

        <a href="teacher_contact.php">
            Contact
        </a>

    </nav>

</header>


<main>


<div class="info-card">

    <h2>Submitted Problems</h2>
</div>
<form method="get">

</form>




    <table
        border="1"

    >

        <tr>

            <th>
                Faculty ID
            </th>

            <th>
                Category
            </th>

            <th>
                Priority
            </th>

            <th>
                Status
            </th>

        </tr>


        <tr>

            <td>
                RVUF001
            </td>

            <td>
                Classroom
            </td>

            <td>
                High
            </td>

            <td>
                In Progress
            </td>

        </tr>


        <tr>

            <td>
                RVUF014
            </td>

            <td>
                Wi-Fi / Internet
            </td>

            <td>
                Medium
            </td>

            <td>
                Pending
            </td>

        </tr>


        <tr>

            <td>
                RVUF022
            </td>

            <td>
                IT Support
            </td>

            <td>
                Low
            </td>

            <td>
                Resolved
            </td>

        </tr>


        <tr>

            <td>
                RVUF031
            </td>

            <td>
                Laboratory
            </td>

            <td>
                High
            </td>

            <td>
                In Progress
            </td>

        </tr>

    </table>

</div>


<div class="info-card">

    <h2>Status Meaning</h2>

    <ul>

        <li>
            <strong>Pending</strong> –
            Problem has been submitted and is awaiting review.
        </li>

        <li>
            <strong>In Progress</strong> –
            The concerned team is working on the problem.
        </li>

        <li>
            <strong>Resolved</strong> –
            Action has been taken on the reported problem.
        </li>

    </ul>

</div>


</main>





</body>

</html>