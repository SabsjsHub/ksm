<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <title>बुकिंग पुष्टि</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f0f8ff;
            color: #333;
            text-align: center;
            padding: 50px;
        }
        .thankyou-box {
            background: #fff;
            border: 2px solid #4caf50;
            border-radius: 10px;
            padding: 40px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h1 {
            color: #4caf50;
            font-size: 28px;
            margin-bottom: 20px;
        }
        .booking-id {
            font-size: 22px;
            color: #000;
            margin-bottom: 20px;
        }
        .message {
            font-size: 18px;
            margin-bottom: 30px;
        }
        .home-button {
            display: inline-block;
            background-color: #4caf50;
            color: #fff;
            padding: 12px 25px;
            font-size: 16px;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease;
        }
        .home-button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

    <div class="thankyou-box">
        <h1>🙏 आपकी बुकिंग सफल रही</h1>

        <div class="booking-id">
            आपकी बुकिंग संख्या है: <strong>{{ 100 + $id }}</strong>
        </div>

        <div class="message">
            आपका पंजीकरण सफलतापूर्वक हो गया है।<br>
            आपके पहुंचने से पहले आवास की जानकारी दे दी जाएगी।<br><br>
            <strong>धन्यवाद!</strong>
        </div>

        <a href="{{ route('home') }}" class="home-button">🏠 होम पेज पर जाएँ</a>
    </div>

</body>
</html>
