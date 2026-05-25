<?php

  header("Access-Control-Allow-Origin: *");
  header("Access-Control-Allow-Methods: POST, DELETE, OPTIONS");
  header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
  // Replace contact@example.com with your real receiving email address
  // $receiving_email_address = 'linkedinvrs@gmail.com';
$subject = $_POST['subject'];

if ($subject === 'Admission Enquiry 2026-27') {
    // Admission page mails
    $receiving_email_address = 'webdeveloper1@adinn.co.in';
        // $receiving_email_address = 'webdeveloper1@adinn.co.in,seoanalyst@adinn.co.in,admissions1421@gmail.com';

} else {
    // Other website forms
    $receiving_email_address = 'linkedinvrs@gmail.com';
}

  // if( file_exists($php_email_form = './php-email-form.php' )) 
   if( file_exists($php_email_form = '../mailService/php-email-form.php' )) {
    include( $php_email_form );
  } else {
    die( 'Unable to load the "PHP Email Form" Library!');
  }

  $contact = new PHP_Email_Form;
  $contact->ajax = true;
  
  $contact->to = $receiving_email_address;
  $contact->from_name = $_POST['name'];
  $contact->from_email = $_POST['email'];
  $contact->subject = $_POST['subject'];

  // Uncomment below code if you want to use SMTP to send emails. You need to enter your correct SMTP credentials
  /*
  $contact->smtp = array(
    'host' => 'example.com',
    'username' => 'example',
    'password' => 'pass',
    'port' => '587'
  );
  */
// Parse message fields
$msg = $_POST['message'];
$details = [];
foreach(explode(' | ', $msg) as $part) {
    $kv = explode(': ', $part, 2);
    if(count($kv) === 2) $details[trim($kv[0])] = trim($kv[1]);
}

$tableMessage = '
<table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;font-family:Arial,sans-serif;width:100%;max-width:500px;">
  <tr style="background:#1a1a5e;color:#fff;">
    <th colspan="2" style="padding:10px;text-align:center;font-size:14px;">Admission Enquiry 2026-27</th>
  </tr>
  <tr><td style="background:#f5f5f5;font-weight:bold;width:40%;padding:8px;">Full Name</td><td style="padding:8px;">'.$_POST['name'].'</td></tr>
  <tr><td style="background:#f5f5f5;font-weight:bold;padding:8px;">Email Address</td><td style="padding:8px;">'.$_POST['email'].'</td></tr>
  <tr><td style="background:#f5f5f5;font-weight:bold;padding:8px;">Phone Number</td><td style="padding:8px;">'.($details['Phone'] ?? '-').'</td></tr>
  <tr><td style="background:#f5f5f5;font-weight:bold;padding:8px;">City</td><td style="padding:8px;">'.($details['City'] ?? '-').'</td></tr>
  <tr><td style="background:#f5f5f5;font-weight:bold;padding:8px;">State</td><td style="padding:8px;">'.($details['State'] ?? '-').'</td></tr>
  <tr><td style="background:#f5f5f5;font-weight:bold;padding:8px;">Degree</td><td style="padding:8px;">'.($details['Degree'] ?? '-').'</td></tr>
  <tr><td style="background:#f5f5f5;font-weight:bold;padding:8px;">Program</td><td style="padding:8px;">'.($details['Program'] ?? '-').'</td></tr>
</table>';
$contact->message = preg_replace('/\s*\n\s*/', ' ', $tableMessage);
// $contact->add_message($tableMessage, '');
  // $contact->add_message( $_POST['message'], 'Details');
  //$contact->add_message( $_POST['message'], 'Message', 10);


  echo $contact->send();
?>
