<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>FixMoto Email Verification</title>
</head>

<body style="margin:0;
             padding:30px;
             background:#f4f5f7;
             font-family:Arial,sans-serif;">

    <div style="max-width:480px;
                margin:auto;
                background:#ffffff;
                padding:30px;
                border-radius:12px;
                border:1px solid #e5e7eb;">

        <h1 style="text-align:center;
                   color:#172033;">
            FIXMOTO
        </h1>

        <h2 style="text-align:center;
                   color:#172033;">
            Email Verification
        </h2>

        <p>Hello,</p>

        <p>
            Use the verification code below to
            {{ $purpose === 'mechanic_access'
                ? 'access your mechanic account'
                : 'verify your FixMoto registration' }}.
        </p>

        <div style="background:#f1f5f9;
                    padding:22px;
                    margin:25px 0;
                    border-radius:8px;
                    text-align:center;
                    font-size:34px;
                    font-weight:bold;
                    letter-spacing:10px;
                    color:#172033;">

            {{ $code }}

        </div>

        <p>
            This code will expire in
            <strong>
                {{ $expirationMinutes }} minutes.
            </strong>
        </p>

        <p>
            Do not share this verification code
            with anyone.
        </p>

        <p>
            If you did not request this code,
            you may ignore this email.
        </p>

        <hr style="border:0;
                   border-top:1px solid #e5e7eb;
                   margin:25px 0;">

        <p style="text-align:center;
                  color:#64748b;
                  font-size:12px;">

            FixMoto Roadside Assistance System

        </p>

    </div>

</body>

</html>