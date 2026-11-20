<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>RVU         </title>

    <link rel="stylesheet" href="CSS.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7fb;
            color: #333;
        }

       
        header {
            background: #173b6c;
            color: white;
            text-align: center;
            padding: 35px 20px;
        }

        header h1 {
            margin: 0;
            font-size: 34px;
            letter-spacing: 1px;
        }

        header p {
            margin: 10px 0 0;
            font-size: 17px;
        }

        
        main {
            max-width: 1100px;
            margin: 50px auto;
            padding: 0 25px;
        }

        .welcome {
            text-align: center;
            margin-bottom: 40px;
        }

        .welcome h2 {
            color: #173b6c;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .welcome p {
            font-size: 17px;
            color: #555;
        }

       
        .portal-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .portal-card {
            background: white;
            border-radius: 12px;
            padding: 35px 25px;
            text-align: center;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.10);
            transition: 0.3s;
        }

        .portal-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .portal-icon {
            font-size: 50px;
            margin-bottom: 15px;
        }

        .portal-card h3 {
            color: #173b6c;
            font-size: 23px;
            margin: 10px 0;
        }

        .portal-card p {
            font-size: 15px;
            line-height: 1.6;
            color: #666;
            min-height: 70px;
        }

        .portal-button {
            display: inline-block;
            margin-top: 15px;
            padding: 12px 25px;
            background: #173b6c;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.3s;
        }

        .portal-button:hover {
            background: #285a96;
        }

        
        footer {
            background: #173b6c;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 60px;
        }

        footer p {
            margin: 5px;
        }

        
        @media (max-width: 800px) {

            .portal-container {
                grid-template-columns: 1fr;
            }

            header h1 {
                font-size: 27px;
            }

            main {
                margin-top: 30px;
            }
        }
    </style>
</head>

<body>

    
    <header>
        <img src="assets/uni-care-logo.jpeg" alt="Uni Care" style="width: 200px;height:auto;display:block;margin:0 auto 12px;">
<h1>RVU Complaint & Feedback System</h1>
    </header>


    
    <main>

        <div class="welcome">
            <h2>Welcome to RV University</h2>

            <p>
                Choose your portal below to report problems,
                check complaint status, or explore the RVU campus.
            </p>
        </div>


        
        <div class="portal-container">

           
            <div class="portal-card">

                

                <h3>Student Portal</h3>

                <p>
                    Submit complaints related to classrooms,
                    laboratories, Wi-Fi, library, hostel,
                    cleanliness, canteen and other student concerns.
                </p>

                <a href="student_home.php" class="portal-button">
                    Enter Student Portal
                </a>

            </div>


           
            <div class="portal-card">

                

                <h3>Teacher Portal</h3>

                <p>
                    Report teaching-facility, laboratory,
                    IT, infrastructure, academic and
                    other faculty-related problems.
                </p>

                <a href="teacher_home.php" class="portal-button">
                    Enter Teacher Portal
                </a>

            </div>


           
            <div class="portal-card">

                

                <h3>RVU Campus Map</h3>

                <p>
                    Explore the RVU campus location and
                    find important campus facilities
                    and areas.
                </p>

                <a href="campus_map.php" class="portal-button">
                    View Campus Map
                </a>

            </div>

        </div>

    </main>



    <footer>


    </footer>

</body>
</html>