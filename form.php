<?php
include("connect.php");

if (
    isset($_POST['name']) && isset($_POST['email'])
    && !empty($_POST['name']) && !empty($_POST['email'])
) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $country = $_POST['country'];
    $state = $_POST['state'];
    $city = $_POST['city'];
    $course = $_POST['course'];
    $category = $_POST['category'];
    $specialization = $_POST['specialization'];
    $income = $_POST['income'];

    // $sql = "INSERT INTO `form` (`name`, `email`) VALUES ('$name','$email')";
    $sql = "INSERT INTO `form`(`name`, `email`, `phone`, `country`, `state`, `city`, `course`, `category`, `specialization`, `income`) VALUES ('$name','$email','$phone','$country','$state','$city','$course','$category','$specialization','$income')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: form.php?success=1");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Apply Online For Admission</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e3f2fd, #f5f7fa);
            margin: 0;
            padding: 40px;
        }

        .form-container {
            max-width: 900px;
            margin: auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }


        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #1976d2;
        }

        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 6px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            padding: 12px;
            border: 1px solid #dcdcdc;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-size: 14px;
        }


        input,
        select {
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input:hover,
        select:hover,
        textarea:hover {
            border-width: 1px;
            border-color: #90caf9;
            cursor: pointer;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #1976d2;
            box-shadow: 0 0 6px rgba(25, 118, 210, 0.3);
        }


        .full-width {
            flex: 100%;
        }

        button {
            width: 100%;
            border-radius: 8px;
        }

        button {
            background: #1976d2;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #0d47a1;
        }


        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <div class="form-container">
        <h2 style="font-size: 2rem;">Apply Online For Admission</h2>
        <div id="successBox">
    <div id="loader" style="display:none;"></div>
</div>
        <?php if(isset($_GET['success'])): ?>
<div id='successBox' style='text-align:center; margin-top:50px; font-family:Arial; transition: all 0.5s ease;'>
    <h2 style='color:green;'>Record inserted successfully! Redirecting to home page in <span id='count'>5</span> seconds...</h2>

</div>

<script>
let timeLeft = 5;
let count = document.getElementById('count');
let box = document.getElementById('successBox');
let loader = document.getElementById('loader');

let timer = setInterval(function(){
    timeLeft--;
    count.innerText = timeLeft;

    if(timeLeft === 1){

        box.style.transform = 'scale(1.1)';
        box.style.opacity = '0.5';
    }

    if(timeLeft <= 0){
        clearInterval(timer);

        loader.style.display = 'block';

        setTimeout(function(){
            window.location.href = 'index.php';
        }, 1000);
    }
}, 1000);
</script>
        <?php endif; ?>
        <form action="form.php" method="post" autocomplete="off">

            <!-- Row 1 -->
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div class="form-group">
                    <label for="country">Country</label>
                    <select id="country" name="country" required>
                        <option value="">Select Country</option>

                    </select>
                </div>
            </div>

            <!-- Row 2 -->
            <div class="form-row">
                <div class="form-group">
                    <label for="mobno">Phone Number</label>
                    <input type="tel" id="mobno" name="mobno" required>
                </div>

                <div class="form-group">
                    <label for="state">State</label>
                    <select id="state" name="state" required>
                        <option value="">Select State</option>

                    </select>
                </div>
            </div>

            <!-- Row 3 -->
            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>





                <div class="form-group">
                    <label for="city">City</label>
                    <select id="city" name="city" required>
                        <option value="">Select City</option>

                    </select>
                </div>
            </div>

            <!-- Row 4 -->
            <div class="form-row">
                <div class="form-group">
                    <label for="course">Course</label>
                    <select id="course" name="course" required>
                        <option value="">Select Course</option>
                        <option>BCA</option>
                        <option>BBA</option>
                        <option>B.Com</option>
                        <option>BBA LLB</option>
                        <option>MBA</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category" required>
                        <option value="">Select Category</option>
                        <option>General</option>
                        <option>OBC</option>
                        <option>SC/ST</option>
                    </select>
                </div>
            </div>

            <!-- Row 5 -->
            <div class="form-row">
                <div class="form-group">
                    <label for="specialization">Specialization</label>
                    <select id="specialization" name="specialization">
                        <option value="">Select Specialization</option>
                        <option>Web Development</option>
                        <option>Data Science</option>
                        <option>Cloud Computing</option>
                        <option>Cyber Security</option>
                        <option>Aritificial Intelligence</option>
                        <option>UI/UX designer</option>
                        <option>Java Developer</option>
                        <option>Python Developer</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="income">Parents Income (Per Year)</label>
                    <input type="number" id="income" name="income" placeholder="Enter amount in INR">
                </div>
            </div>

            <!-- Submit  -->
            <div class="form-row">
                <div class="form-group full-width">
                    <button type="submit">Submit</button>
                    <a style="margin-top: 10px;text-align: center;width: 100%;text-decoration: none;" href="index.php">Go Back</a>

                </div>
            </div>

        </form>
    </div>

    <script>
        const apiKey = "a7e258a8a7cc3889b37b3932871369d59c04d5f30c197579cda3d20191aea39e";

        // Load Countries
        fetch("https://api.countrystatecity.in/v1/countries", {
                headers: {
                    "X-CSCAPI-KEY": apiKey
                }
            })
            .then(res => res.json())
            .then(data => {
                let country = document.getElementById("country");
                data.forEach(c => {
                    country.innerHTML += `<option value="${c.iso2}">${c.name}</option>`;
                });
            });

        // When Country Changes → Load States
        document.getElementById("country").addEventListener("change", function() {
            let countryCode = this.value;
            let state = document.getElementById("state");
            state.innerHTML = "<option>Select State</option>";

            fetch(`https://api.countrystatecity.in/v1/countries/${countryCode}/states`, {
                    headers: {
                        "X-CSCAPI-KEY": apiKey
                    }
                })
                .then(res => res.json())
                .then(data => {
                    data.forEach(s => {
                        state.innerHTML += `<option value="${s.iso2}">${s.name}</option>`;
                    });
                });
        });

        // When State Changes → Load Cities
        document.getElementById("state").addEventListener("change", function() {
            let countryCode = document.getElementById("country").value;
            let stateCode = this.value;
            let city = document.getElementById("city");
            city.innerHTML = "<option>Select City</option>";

            fetch(`https://api.countrystatecity.in/v1/countries/${countryCode}/states/${stateCode}/cities`, {
                    headers: {
                        "X-CSCAPI-KEY": apiKey
                    }
                })
                .then(res => res.json())
                .then(data => {
                    data.forEach(c => {
                        city.innerHTML += `<option value="${c.name}">${c.name}</option>`;
                    });
                });
        });
    </script>

</body>

</html>