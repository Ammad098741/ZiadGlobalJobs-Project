<?php
    include('DatabaseConct.php');


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $UserType = $_POST["UserType"];
    $Name = $_POST["Name"];
    $Email = $_POST["Email"];
    $Password = $_POST["Password"];
    $CNIC = $_POST["CNIC"];
    $Address = $_POST["Address"];
    $Gender = $_POST["Gender"];
    $Phone = $_POST["Phone"];

    // File Upload
    $file_name = $_FILES["profile_pic"]["name"];
    $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
    $temporary_path = $_FILES["profile_pic"]["tmp_name"];
    $permanent_path = "ProfilePic/dp_" . time() . "." . $file_extension;

    move_uploaded_file($temporary_path, $permanent_path);

    // echo "<pre>";
    // print_r($_POST);
    // echo "</pre>";
    // exit;


    // Insert Query
    $sql = "INSERT INTO USER (UserType, Name, Email, CNIC, Address, Gender, Phone, ProfilePicture, Password)
            VALUES ('$UserType','$Name','$Email','$CNIC','$Address','$Gender','$Phone','$permanent_path','$Password')";

    $db_response = $connection->query($sql);

    if ($db_response === true) {
        echo "<script>alert('Record inserted successfully!');</script>";
    } else {
        echo "Error: " . $connection->error;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registration | Zaid Global Jobs</title>

  <style>
    /* -------------------- GLOBAL STYLES -------------------- */
    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #e8f9ff, #f7feff);
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* -------------------- NAVBAR -------------------- */
    nav {
      width: 100%;
      background: linear-gradient(90deg, #0066ff, #00c6ff);
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 30px;
      box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
      flex-wrap: wrap;
    }

    nav img {
      height: 45px;
      width: auto;
      border-radius: 10px;
      background: white;
      padding: 5px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    nav .nav-buttons {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
    }

    nav button {
      background: transparent;
      border: 2px solid rgba(255, 255, 255, 0.8);
      color: white;
      font-weight: 600;
      padding: 8px 15px;
      border-radius: 25px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    nav button:hover {
      background: white;
      color: #007aff;
      transform: translateY(-2px);
    }

    /* Mobile responsive navbar */
    @media (max-width: 600px) {
      nav {
        flex-direction: column;
        align-items: flex-start;
        padding: 15px 20px;
      }

      nav .nav-buttons {
        width: 100%;
        justify-content: flex-start;
        margin-top: 10px;
      }

      nav button {
        width: 100%;
        text-align: center;
      }
    }

    /* -------------------- FORM CONTAINER -------------------- */
    .form-container {
      flex-grow: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px 20px;
    }

    .form {
      background: #fff;
      padding: 30px 40px;
      border-radius: 20px;
      box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.1);
      width: 400px;
      max-width: 90%;
      text-align: left;
      transition: all 0.3s ease;
    }

    .form:hover {
      transform: translateY(-5px);
    }

    /* Header text */
    .form-header p {
      font-size: 26px;
      text-align: center;
      font-weight: 600;
      color: #007bff;
      margin-bottom: 20px;
    }

    /* Label styling */
    .label {
      font-weight: 500;
      color: #333;
      font-size: 15px;
    }

    /* Inputs and textarea */
    .my_input,
    select,
    textarea {
      width: 100%;
      padding: 10px 12px;
      margin-top: 5px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 10px;
      font-size: 15px;
      transition: border 0.3s ease, box-shadow 0.3s ease;
    }

    .my_input:focus,
    select:focus,
    textarea:focus {
      border-color: #00aaff;
      box-shadow: 0 0 8px rgba(0, 170, 255, 0.3);
      outline: none;
    }

    /* File input */
    .Image {
      border: none;
      margin-top: 5px;
      margin-bottom: 15px;
    }

    /* Buttons */
    #Application,
    #Reset {
      width: 48%;
      padding: 10px;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      font-weight: 500;
      color: #fff;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    #Application {
      background: linear-gradient(90deg, #007bff, #00c3ff);
    }

    #Application:hover {
      background: linear-gradient(90deg, #0066cc, #00aaff);
      transform: scale(1.05);
    }

    #Reset {
      background: linear-gradient(90deg, #ff4b5c, #ff6f61);
    }

    #Reset:hover {
      background: linear-gradient(90deg, #ff3645, #ff5c52);
      transform: scale(1.05);
    }

    /* Checkbox styling */
    #radio {
      margin-right: 8px;
      transform: scale(1.2);
    }
  </style>
</head>

<body>
  <nav>
    <img src="Logo maker project-3.png" alt="Zaid Global Jobs Logo" />
    <div>
      <button onclick="window.location.href='Index.php'">Home</button>
      <button onclick="window.location.href='Registration.php'">Registration</button>
      <button onclick="window.location.href='Contact.php'">Contact Us</button>
    </div>
  </nav>

  <div class="form-container">
    <form class="form" method="post" action="/ZaidGlobalJobs/Registration.php" enctype="multipart/form-data">
      <div class="form-header">
        <p>Registration Form</p>
      </div>

      <label class="label">User Type:</label>
      <select name="UserType" id="usertype">
        <option value="">Select UserType</option>
        <option value="Admin">Admin</option>
        <option value="JobOwner">Job Owner</option>
        <option value="Agent">Agent</option>
      </select>

      <label class="label">Full Name:</label>
      <input type="text" class="my_input" name="Name" required pattern="[A-Za-z\s]+" title="Only alphabets allowed" />

      <label class="label">Email:</label>
      <input type="email" class="my_input" name="Email"
        required pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
        title="Enter a valid Email ID (e.g., example@mail.com)" />

      <label class="label">CNIC:</label><br/>
    <input type="text" class="my_input" name="CNIC" 
       required 
       pattern="\d{5}-\d{7}-\d{1}" 
       title="Enter a valid CNIC number (e.g. 12345-6789012-3)" 
       placeholder="12345-6789012-3" />

      <label for="address" class="label">Address:</label>
      <textarea name="Address" id="address" required maxlength="200" cols="30" rows="3"
        placeholder="Enter your address"></textarea>

      <label class="label">Gender:</label>
      <select name="Gender" id="gender">
        <option value="">Select Gender</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
      </select>

      <label for="Phone" class="label">Phone Number:</label>
      <input type="tel" class="my_input" name="Phone" required pattern="\d{11}" title="Only 11 digits allowed" />

      <label for="img" class="label">Profile Picture:</label>
      <input type="file" accept="image/png, image/jpeg, image/jpg, image/webp" required class="Image"
        name="profile_pic" />

        <label class="label">Password:</label><br/>
        <input type="password" name="Password" class="my_input" title="Password must be at least 8 characters and include one uppercase letter, one lowercase letter, one number, and one special character." />

        <br/>

      <label class="label"><input type="checkbox" id="radio" required />I accept the terms and conditions</label><br />

      <div style="display: flex; justify-content: space-between; margin-top: 10px;">
        <button type="submit" id="Application">SignUp</button>
        <button type="reset" id="Reset">Reset</button>
      </div>
    </form>
  </div>
</body>
</html>
