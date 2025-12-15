<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to {{ config('app.name') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #E5E5E5;
            padding: 20px;
            margin: 0;
        }

        p {
            color: #666;
            font-size: 16px;
            line-height: 1.5;
            margin-top: 20px;
            margin-bottom: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
        }

        .header {
            background: #2D9CDB;
            color: #ffffff;
            padding: 30px 20px;
            text-align: center;
        }

        .content {
            background: #FFFFFF;
            padding: 30px 20px;
        }

        .button {
            background: #2D9CDB;
            color: #FFFFFF;
            padding: 12px 24px;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
            font-weight: bold;
            margin: 20px 0;
        }

        .footer {
            color: #999;
            font-size: 14px;
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        @media only screen and (max-width: 600px) {
            body {
                padding: 10px;
            }

            .content {
                padding: 20px 15px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
            <tr>
                <td align="center">
                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation"
                        style="background:#FFFFFF;border-radius:6px;overflow:hidden;">
                        <!-- Header -->
                        <tr>
                            <td class="header">
                                <h1 style="margin:0; font-size: 28px;">Welcome to {{ config('app.name') }}</h1>
                            </td>
                        </tr>

                        <!-- Content -->
                        <tr>
                            <td class="content">
                                <h2 style="color: #333; margin-top: 0;">Hello {{ $user->name ?? 'User' }},</h2>

                                <p>Thank you for registering at <strong>{{ config('app.name') }}</strong>. We're excited
                                    to have you on board!</p>

                                <p>Here are your account details:</p>

                                <table style="background: #f8f9fa; padding: 15px; border-radius: 4px; margin: 20px 0;">
                                    <tr>
                                        <td style="padding: 5px 10px;"><strong>Name:</strong></td>
                                        <td style="padding: 5px 10px;">{{ $user->name }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 5px 10px;"><strong>Email:</strong></td>
                                        <td style="padding: 5px 10px;">{{ $user->email }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 5px 10px;"><strong>Account Type:</strong></td>
                                        <td style="padding: 5px 10px;">{{ $user->user_type }}</td>
                                    </tr>
                                </table>

                                <p>You can now access your account and start exploring our platform.</p>

                                <div style="text-align: center;">
                                    <a href="{{ url('/') }}" class="button">Visit Our Store</a>
                                </div>

                                <p style="color: #999; font-size: 14px; text-align: center;">
                                    If you have any questions, please don't hesitate to contact our support team.
                                </p>
                            </td>
                        </tr>

                        <!-- Footer -->
                        <tr>
                            <td class="footer">
                                <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>
