<?php 

// SUBJECT
$subject = "Leave Approval Request - $employeeName";

// HTML MESSAGE BODY
$message = '
<div style="font-family: Arial, sans-serif; background-color:#f4f6f8; padding:30px;">
  <div style="max-width:600px; margin:auto; background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.08);">
    
    <!-- Header with Logo -->
    <div style="background:#0F5A4A; padding:20px; text-align:center;">
      <img src="https://mahachai.in/logo.png" alt="Maha Chai Logo" style="max-height:60px;">
    </div>

    <!-- Body Content -->
    <div style="padding:30px; color:#333;">
      <p style="font-size:16px;">Dear Sir/Madam,</p>

      <p style="font-size:15px; line-height:1.6;">
        Your team member <strong>'.$employeeName.'</strong> has applied for 
        <strong>'.$leaveDays.' day leave from '.$from.' to '.$to.'.</strong>.
      </p>

      <p style="font-size:15px; line-height:1.6;">
        Kindly review the leave request and approve or reject it at your earliest convenience.
      </p>

      <p style="margin-top:30px;">Thank you.</p>

      <p style="margin-top:25px;">
        Regards,<br>
        <strong>Maha Chai</strong>
      </p>
    </div>

    <!-- Footer -->
    <div style="background:#f1f1f1; padding:15px; text-align:center; font-size:12px; color:#777;">
      This is an automated leave notification email from Maha Chai.
    </div>

  </div>
</div>
';

// PLAIN TEXT VERSION
$altMessage = "Dear Sir/Madam,

Your team member ".$employeeName." has applied for ".$leaveDays." day leave.

Kindly review the leave request and approve or reject it at your earliest convenience.

Thank you.

Regards,
Maha Chai";

?>
