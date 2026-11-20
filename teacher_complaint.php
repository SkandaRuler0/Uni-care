<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Raise a Concern</title>

    <link rel="stylesheet" href="CSS.css">
        <style>
        form {
  border-radius: 5px;
  background-color: #286a96
  padding: 20px;
}

label {display: block;}

input[type=text], select {
  width: 100%;
  padding: 12px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #1a1818;
  border-radius: 4px;
  box-sizing: border-box;
}
input[type=textarea], select {
  width: 50%;
  padding: 12px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #1a1818;
  border-radius: 4px;
  box-sizing: border-box;
}
input[type=email],select {
  width: 100%;
  padding: 12px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #1a1818;
  border-radius: 4px;
  box-sizing: border-box;
}

input[type=submit] {
  width: 100%;
  background-color: #1590e8;
  color: white;
  padding: 14px;
  margin: 8px 0;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
</style>

</head>


<body>


<header>

    <img src="assets/uni-care-logo.jpeg" alt="Uni Care" style="width:180px;height:auto;display:block;margin:0 auto 12px;">
<h1>Raise a Concern</h1>

    <nav>

        <a href="teacher_home.php">
            Home
        </a>

        <a href="teacher_complaint.php">
            Raise a Concern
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

<div class="form-card">

<form action="submit_complaint.php" method="post">   <input type="hidden" name="submitter_type" value="Teacher">


    <label for="teachername">
        Teacher Name:
    </label>

    <input
        type="text"
        id="teachername"
        name="teachername"
        required
    ><br><br>


    <label for="email">
        Official Email Address:
    </label>

    <input
        type="email"
        id="email"
        name="email"
        required
    ><br><br>


    <label for="facultyid">
        Faculty / Employee ID:
    </label>

    <input
        type="text"
        id="facultyid"
        name="facultyid"
        required
    ><br><br>


    <label for="department">
        Department / School:
    </label>

    <select
        id="department"
        name="department"
        required
    >

        <option value="">
            -- Select Department / School --
        </option>

        <option>
            School of Business
        </option>

        <option>
            School of Liberal Arts and Sciences
        </option>

        <option>
            School of Design and Innovation
        </option>

        <option>
            School of Economics
        </option>

        <option>
            School of Computer Science and Engineering
        </option>

        <option>
            School of Law
        </option>

        <option>
            School of Film, Media and Creative Arts
        </option>

        <option>
            Other
        </option>

    </select><br><br>


    <label for="category">
        Problem Category:
    </label>

    <select
        id="category"
        name="category"
        required
    >

        <option value="">
            -- Select Problem Category --
        </option>

        <option>
            Classroom / Teaching Facility
        </option>

        <option>
            Laboratory / Equipment
        </option>

        <option>
            Wi-Fi / Internet
        </option>

        <option>
            Computer / IT Support
        </option>

        <option>
            Timetable / Academic
        </option>

        <option>
            Faculty Office / Workspace
        </option>

        <option>
            Infrastructure / Maintenance
        </option>

        <option>
            Administrative Support
        </option>

        <option>
            Other
        </option>

    </select><br><br>


    <label>
        Priority:
    </label>

    <div class="radio-group">

        <input
            type="radio"
            id="low"
            name="priority"
            value="low"
            required
        >

        <label for="low">
            Low
        </label>


        <input
            type="radio"
            id="medium"
            name="priority"
            value="medium"
        >

        <label for="medium">
            Medium
        </label>


        <input
            type="radio"
            id="high"
            name="priority"
            value="high"
        >

        <label for="high">
            High
        </label><br><br>

    </div>


    <label for="location">
        Problem Location:
    </label>

    <input
        type="text"
        id="location"
        name="location"
    
    ><br><br>


    <label for="description">
        Describe Your Problem:
    </label>

    <textarea
        id="description"
        name="description"
        rows="6"
    
    ></textarea><br><br>


    <label class="checkbox-label">

        <input
            type="checkbox"
            id="confirm"
            name="confirm"
            required
        >

        I confirm that the information provided is correct.

    </label><br><br>


    <br>


    <input
        type="submit"
        value="Submit Problem"
    >





</form>

</div>


<h2>Important Instructions</h2>

<ul>

    <li>
        Provide your official faculty details.
    </li>

    <li>
        Select the category that best matches your problem.
    </li>

    <li>
        Mention the exact location if the problem is related
        to a physical facility.
    </li>

    <li>
        Clearly describe the problem.
    </li>

    <li>
        Select the appropriate priority level.
    </li>

</ul>

</main>





</body>

</html>