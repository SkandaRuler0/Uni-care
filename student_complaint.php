<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Submit Complaint</title>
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
<h1>Submit a Complaint</h1>

        <nav>
            <a href="student_home.php">Home</a> 
            <a href="student_complaint.php">Submit Complaint</a> 
            <a href="student_status.php">Complaint Status</a> 
            <a href="student_contact.php">Contact</a>
        </nav>

    

    </header>

    <main>

        <h2>Complaint Form</h2>

        <form action="submit_complaint.php" method="post">           
             <input type="hidden" name="submitter_type" value="Student">

            <label for="name">Student Name:</label>
            <br>

            <input
                type="text"
                id="name"
                name="name"
                required
            >

            <br><br>


            <label for="studentid">Student ID:</label>
            <br>

            <input
                type="text"
                id="studentid"
                name="studentid"
                required
            >

            <br><br>


            <label for="email">Email:</label>
            <br>

            <input
                type="email"
                id="email"
                name="email"
                required
            >

            <br><br>


            <label for="category">Complaint Category:</label>
            <br>

            <select id="category" name="category">

                <option value="classroom">Classroom</option>
                <option value="laboratory">Laboratory</option>
                <option value="wifi">Wi-Fi / Internet</option>
                <option value="library">Library</option>
                <option value="hostel">Hostel</option>
                <option value="cleanliness">Cleanliness</option>
                <option value="other">Other</option>

            </select>

            <br><br>

            
            <label>Priority:</label>
            <br>

            <input
                type="radio"
                id="low"
                name="priority"
                value="low"
            >

            <label for="low">Low</label>

            

            <input
                type="radio"
                id="medium"
                name="priority"
                value="medium"
            >

            <label for="medium">Medium</label>

           

            <input
                type="radio"
                id="high"
                name="priority"
                value="high"
            >

            <label for="high">High</label>
            <br>



            <label for="description">
                Describe Your Complaint:
            </label>

            <br>

            <textarea
                id="description"
                name="description"
                rows="6"
                cols="40"
                required
            ></textarea>

            <br><br>


            <input
                type="checkbox"
                id="confirm"
                name="confirm"
                required
            >

            <label for="confirm">
                I confirm that the information provided is correct.
            </label>

            <br><br>

<label for="submit"></label>
            <input
              type="Submit"
                value="Submit Complaint"
            >
</form>
</main>
</body>
</html>