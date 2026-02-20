<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>New Message</title>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h2 {
            color: #0d6efd;
        }

        .info-box {
            background: #f1f3f5;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .label {
            font-weight: bold;
            color: #495057;
        }

        .message-box {
            background: #e9ecef;
            padding: 20px;
            border-radius: 8px;
            margin-top: 10px;
        }

        .footer {
            text-align: center;
            font-size: 13px;
            color: #6c757d;
            margin-top: 30px;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>📩 New Message</h2>
        </div>

        <div class="info-box">
            <p><span class="label">👤 Name:</span> {{ $data['name'] }}</p>
            <p><span class="label">📧 Email:</span> {{ $data['email'] }}</p>
            <p><span class="label">📝 Supject:</span> {{ $data['subject'] }}</p>
        </div>

        <div>
            <span class="label">💬 Message:</span>
            <div class="message-box">
                {{ $data['message'] }}
            </div>
        </div>

        <div class="footer">
            This message was sent from the contact form on your website.
        </div>

    </div>

</body>

</html>
