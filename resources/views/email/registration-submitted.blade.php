<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pharmacy Registration Submitted</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">
    <h1>Pharmacy Registration Submitted</h1>

    <p>Dear {{ $pharmacy->owner_name }},</p>

    <p>Your pharmacy registration has been submitted successfully.</p>

    <p><strong>Pharmacy Name:</strong> {{ $pharmacy->pharmacy_name }}</p>
    <p><strong>Drug License Number:</strong> {{ $pharmacy->drug_license_number }}</p>
    <p><strong>Email:</strong> {{ $pharmacy->email }}</p>
    <p><strong>Phone:</strong> {{ $pharmacy->phone }}</p>

    <p>Your pharmacy is currently <strong>pending verification</strong>. You will be notified once it is approved.</p>

    <p>Thank you,<br>Provider Portal Team</p>
</body>
</html>