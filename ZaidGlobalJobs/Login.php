<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | Zaid Global Jobs</title>

  <style>
    /* ---------------- GLOBAL THEME ---------------- */
    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #e8f9ff, #f7feff);
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* ---------------- NAVBAR ---------------- */
    nav {
      width: 100%;
      background: linear-gradient(90deg, #0066ff, #00c6ff);
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 30px;
      box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
    }

    nav img {
      height: 45px;
      width: auto;
      border-radius: 10px;
      background: white;
      padding: 5px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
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

    /* ---------------- LOGIN CONTAINER ---------------- */
    .login-container {
      flex-grow: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px 20px;
    }

    form {
      background: #ffffff;
      padding: 40px 35px;
      border-radius: 20px;
      box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.1);
      width: 380px;
      max-width: 90%;
      text-align: center;
      transition: all 0.3s ease;
    }

    form:hover {
      transform: translateY(-5px);
    }

    h2 {
      color: #007bff;
      margin-bottom: 25px;
      font-size: 1.8rem;
    }

    label {
      font-weight: 500;
      color: #333;
      display: block;
      margin-top: 12px;
      text-align: left;
    }

    input {
      width: 100%;
      padding: 10px 12px;
      margin-top: 6px;
      border: 1px solid #ccc;
      border-radius: 10px;
      font-size: 15px;
      transition: border 0.3s ease, box-shadow 0.3s ease;
    }

    input:focus {
      border-color: #00aaff;
      box-shadow: 0 0 8px rgba(0, 170, 255, 0.3);
      outline: none;
    }

    /* ---------------- BUTTON ---------------- */
    button[type="submit"] {
      width: 100%;
      background: linear-gradient(90deg, #007bff, #00c3ff);
      color: #fff;
      border: none;
      border-radius: 10px;
      padding: 12px;
      font-size: 16px;
      font-weight: 600;
      margin-top: 20px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    button[type="submit"]:hover {
      background: linear-gradient(90deg, #0066cc, #00aaff);
      transform: scale(1.05);
    }

    /* ---------------- LINKS ---------------- */
    .links {
      margin-top: 15px;
      display: flex;
      justify-content: space-between;
      font-size: 14px;
    }

    .links a {
      color: #007bff;
      text-decoration: none;
      transition: 0.3s;
    }

    .links a:hover {
      text-decoration: underline;
    }

    /* ---------------- CHECKBOX ---------------- */
    .checkbox-wrapper {
      display: flex;
      align-items: center;
      justify-content: flex-start;
      margin-top: 15px;
      gap: 10px;
      padding-left: 3px;
    }

    .checkbox-wrapper input[type="checkbox"] {
      width: 18px;
      height: 18px;
      accent-color: #007bff;
      cursor: pointer;
    }

    .checkbox-wrapper label {
      color: #444;
      font-size: 15px;
      cursor: pointer;
    }

  </style>
</head>

<body>
  <nav>
    <img src="Logo maker project-3.png" alt="Zaid Global Jobs Logo" />
    <div>
      <button onclick="window.location.href='Index.php'">Home</button>
      <button onclick="window.location.href='Registration.php'">Sign Up</button>
      <button onclick="window.location.href='Contact.php'">Contact</button>
    </div>
  </nav>

  <div class="login-container">
    <form action="Login_Post.php" method="post">
      <h2>Welcome Back!</h2>

      <label for="email">Email Address:</label>
      <input type="email" id="email" name="Email"
             required
             pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
             placeholder="Enter your email">

      <label for="password">Password:</label>
      <input type="password" id="password" name="Password"
             required
             minlength="8"
             placeholder="Enter your password">

      <!-- Remember Me Checkbox -->
      <div class="checkbox-wrapper">
        <input type="checkbox" id="remember" name="remember">
        <label for="remember">Remember Me</label>
      </div>

      <button type="submit">Sign In</button>

      <div class="links">
        <a href="ForgotPassword.php">Forgot Password?</a>
        <a href="Registration.php">Create Account</a>
      </div>
    </form>
  </div>
</body>
</html>
