<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Booking Confirmed</title>
</head>
<body style="background-color: #0f172a; margin: 0; padding: 0; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #ffffff;">
    
    <table width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #0f172a; padding: 40px 0;">
        <tr>
            <td align="center">
                
                <table width="600" border="0" cellspacing="0" cellpadding="0" style="background-color: #1e293b; border-radius: 16px; border: 1px solid #334155; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5);">
                    
                    <tr>
                        <td align="center" style="padding: 40px 0 20px 0;">
                            <h1 style="margin: 0; font-size: 32px; font-weight: 800; color: #818cf8; letter-spacing: -1px;">SlotBot 🤖</h1>
                            <p style="margin: 5px 0 0 0; font-size: 14px; color: #94a3b8; text-transform: uppercase; letter-spacing: 2px;">Studio OS</p>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding: 0 0 30px 0;">
                            <span style="background-color: #064e3b; color: #34d399; padding: 8px 16px; border-radius: 20px; font-size: 14px; font-weight: bold; border: 1px solid #059669;">
                                ✅ Booking Confirmed
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td style="border-bottom: 1px solid #334155;"></td>
                    </tr>

                    <tr>
                        <td style="padding: 40px 40px 20px 40px;">
                            <p style="margin: 0 0 20px 0; font-size: 18px; line-height: 28px; color: #f1f5f9;">
                                Hello <strong>{{ $booking->user->name }}</strong>! 👋
                            </p>
                            <p style="margin: 0 0 20px 0; font-size: 16px; line-height: 26px; color: #cbd5e1;">
                                We are absolutely thrilled to host you! Your session is officially locked in, and we've already started prepping the studio for your arrival.
                            </p>
                            <p style="margin: 0 0 0 0; font-size: 16px; line-height: 26px; color: #94a3b8;">
                                Whether you're here to record, edit, or just create magic, we've got the rig ready for you. We can't wait to see what you create!
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 0 40px 20px 40px;">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #0f172a; border-radius: 12px; border: 1px solid #334155;">
                                <tr>
                                    <td width="50%" style="padding: 20px; border-right: 1px solid #334155;">
                                        <p style="margin: 0; font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: bold; letter-spacing: 1px;">Start Time</p>
                                        <p style="margin: 5px 0 0 0; font-size: 18px; color: #ffffff; font-weight: bold;">
                                            {{ \Carbon\Carbon::parse($booking->start_time)->format('h:i A') }}
                                        </p>
                                        <p style="margin: 0; font-size: 14px; color: #94a3b8;">
                                            {{ \Carbon\Carbon::parse($booking->start_time)->format('M d, Y') }}
                                        </p>
                                    </td>
                                    <td width="50%" style="padding: 20px;">
                                        <p style="margin: 0; font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: bold; letter-spacing: 1px;">End Time</p>
                                        <p style="margin: 5px 0 0 0; font-size: 18px; color: #ffffff; font-weight: bold;">
                                            {{ \Carbon\Carbon::parse($booking->end_time)->format('h:i A') }}
                                        </p>
                                        <p style="margin: 0; font-size: 14px; color: #94a3b8;">
                                            {{ \Carbon\Carbon::parse($booking->end_time)->format('M d, Y') }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 0 40px 40px 40px;">
                            <div style="background-color: #1e293b; border: 1px dashed #475569; border-radius: 12px; padding: 20px; text-align: center;">
                                <p style="margin: 0 0 8px 0; font-size: 11px; color: #818cf8; text-transform: uppercase; font-weight: bold; letter-spacing: 1px;">📍 Studio Location</p>
                                <p style="margin: 0; font-size: 16px; color: #ffffff; font-weight: 500;">
                                    1707- B2, Futec Gateway, Noida
                                </p>
                                <p style="margin: 5px 0 0 0; font-size: 13px; color: #64748b;">
                                    (See you there!)
                                </p>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding: 0 40px 40px 40px;">
                            <a href="{{ url('/') }}" style="display: block; width: 100%; background-color: #4f46e5; color: #ffffff; text-decoration: none; padding: 16px 0; border-radius: 8px; font-weight: bold; text-align: center; box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.4); transition: background-color 0.3s;">
                                Open Dashboard
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding: 20px; background-color: #0f172a; border-top: 1px solid #334155;">
                            <p style="margin: 0; font-size: 12px; color: #475569;">
                                © {{ date('Y') }} SlotBot Studio. All rights reserved.<br>
                                1707- B2, Futec Gateway, Noida
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>