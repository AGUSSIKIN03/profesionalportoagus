<?php

$receiving_email_address = 'agusandiono8@gmail.com';

include 'config.php';

// CEK FILE PHP EMAIL FORM
if (file_exists($php_email_form = '../assets/vendor/php-email-form/php-email-form.php')) {
    include($php_email_form);
} else {
    die('Unable to load the "PHP Email Form" Library!');
}

// BUAT OBJECT EMAIL
$contact = new PHP_Email_Form;
$contact->ajax = true;

$contact->to = $receiving_email_address;

// AMBIL DATA FORM
$name    = htmlspecialchars($_POST['name']);
$email   = htmlspecialchars($_POST['email']);
$subject = htmlspecialchars($_POST['subject']);
$message = htmlspecialchars($_POST['message']);

// EMAIL SETTING
$contact->from_name  = $name;
$contact->from_email = $email;
$contact->subject    = $subject;

// SIMPAN KE DATABASE
$query = "INSERT INTO messages (name, email, subject, message)
VALUES ('$name', '$email', '$subject', '$message')";

$result = mysqli_query($conn, $query);

// CEK QUERY DATABASE
if(!$result){
    die("Query Error: " . mysqli_error($conn));
}

// ISI EMAIL
$contact->add_message($name, 'From');
$contact->add_message($email, 'Email');
$contact->add_message($message, 'Message', 10);

// KIRIM EMAIL
echo $contact->send();

?>