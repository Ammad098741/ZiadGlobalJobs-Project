<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        body{
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg,#e8f9ff,#f7feff);
    margin:0;
}

/* NAV */
nav {
    background: linear-gradient(90deg, #0066ff, #00c6ff);
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
}
nav img {
    height: 45px;
    background: white;
    padding: 5px;
    border-radius: 10px;
}
nav button {
    background: transparent;
    border: 2px solid white;
    color: white;
    padding: 8px 16px;
    margin-left: 10px;
    border-radius: 25px;
    cursor: pointer;
    font-weight: 600;
}
nav button:hover {
    background: white;
    color: #007aff;
}
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <nav>
    <img src="Logo maker project-3.png" alt="Zaid Global Jobs Logo" />
    <div>
        <button onclick="window.location.href='Index.php'">Home</button>
        <button onclick="window.location.href='AdminPortal.php'">Portal</button>
    </div>
    </nav>

</body>
</html>