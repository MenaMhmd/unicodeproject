<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Contact Form Submission — Unicode Agency</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f4f6f8;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%
        }

        table {
            border-spacing: 0;
            border-collapse: collapse
        }

        a {
            text-decoration: none
        }

        @media only screen and (max-width:600px) {
            .container {
                width: 100% !important
            }

            .px {
                padding-left: 16px !important;
                padding-right: 16px !important
            }

            .py {
                padding-top: 16px !important;
                padding-bottom: 16px !important
            }

            .title {
                font-size: 20px !important
            }
        }
    </style>
</head>

<body style="background:#f4f6f8">
    <table role="presentation" width="100%" bgcolor="#f4f6f8">
        <tr>
            <td align="center" style="padding:24px;">
                <table role="presentation" class="container" width="600" style="width:600px;background:#ffffff;border-radius:10px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.06)">
                    <!-- Header -->
                    <tr>
                        <td style="background:#0a5bd3;padding:16px 24px;color:#ffffff">
                            <table role="presentation" width="100%">
                                <tr>

                                    <td valign="middle" align="left" style="padding-left:12px">
                                        <div style="font-size:12px;opacity:.9">Unicode Agency</div>
                                        <div class="title" style="font-size:22px;font-weight:700;color:#ffffff;line-height:26px;margin-top:2px">
                                            Contact Form Submission
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <!-- Body -->
                    <tr>
                        <td class="px py" style="padding:20px 24px">
                            <p style="margin:0 0 16px 0;color:#22304a;font-size:14px;line-height:20px">Dear Team,</p>
                            <p style="margin:0 0 16px 0;color:#22304a;font-size:14px;line-height:20px">
                                You have received a new contact form submission from the Unicode Agency website.
                                Please find the details below:
                            </p>

                            <p style="margin:0 0 6px 0;color:#22304a;font-size:14px;line-height:20px"><strong>Contact Details</strong></p>
                            <p style="margin:0 0 16px 0;color:#22304a;font-size:14px;line-height:20px">
                                • Name: <strong>{{ $contactData['name'] ?? 'N/A' }}</strong><br>
                                • Email: <strong>{{ $contactData['email'] ?? 'N/A' }}</strong><br>
                                • Message: <strong>{{ $contactData['message'] ?? 'N/A' }}</strong>
                            </p>

                            <p style="margin:0 8px 6px 0;color:#22304a;font-size:14px;line-height:20px">
                                Please respond to this inquiry at your earliest convenience.
                            </p>

                            <!-- Button -->
                            <table role="presentation" border="0" cellspacing="0" cellpadding="0" style="margin:8px 0 6px 0">
                                <tr>
                                    <td align="left" bgcolor="#0a5bd3" style="border-radius:10px">
                                        <a href="mailto:{{ $contactData['email'] ?? '#' }}"
                                            style="display:inline-block;padding:12px 20px;font-size:14px;font-weight:700;color:#ffffff;background:#0a5bd3;border-radius:10px">
                                            Reply to Sender
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:16px 0 0 0;color:#22304a;font-size:13px">For any questions about this submission, please contact the development team.</p>
                            <p style="margin:10px 0 0 0;color:#22304a;font-size:13px">Best regards,<br>Unicode Agency Team</p>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td style="background:#f0f3f8;padding:12px 24px;color:#5a6b85;font-size:12px">
                            This is an automatically generated email from a contact form submission.
                        </td>
                    </tr>
                </table>
                <div style="font-size:11px;color:#7a8599;margin-top:10px"> {{ date('Y') }} Unicode Agency. All rights reserved.</div>
            </td>
        </tr>
    </table>
</body>

</html>