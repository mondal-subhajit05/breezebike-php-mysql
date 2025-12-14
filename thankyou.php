<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Thank You</title>
<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        background: linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)), url('https://wallpapercave.com/wp/wp7153351.png') no-repeat center center/cover;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        text-align: center;
    }

    .thank-you-container {
        background: rgba(0, 0, 0, 0.6);
        padding: 40px;
        border-radius: 15px;
        max-width: 500px;
        width: 90%;
        animation: fadeIn 1s ease-in-out;
    }

    h1 {
        font-size: 2.5rem;
        margin-bottom: 10px;
    }

    p {
        font-size: 1.2rem;
    }

    a {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 20px;
        background-color: #2bdac7;
        color: white;
        text-decoration: none;
        border-radius: 30px;
        transition: background-color 0.3s ease;
    }

    a:hover {
        background-color: #22b3a4;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body>


<div class="thank-you-container">
    <h1>Thank You!</h1>
    <p>Your message has been successfully sent. We will get back to you soon.</p>
    <a href="main.php">Back to Home</a>
</div>

</body>
</html>

