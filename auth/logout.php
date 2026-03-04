<?php
// ១. ចាប់ផ្ដើម Session ដើម្បីអាចចូលទៅលុបវាបាន
session_start();

// ២. លុបរាល់តម្លៃ variable ទាំងអស់ដែលមានក្នុង Session
session_unset();

// ៣. បំផ្លាញ Session ទាំងស្រុងចេញពី Server
session_destroy();

// ៤. បញ្ជូនអ្នកប្រើប្រាស់ត្រឡប់ទៅទំព័រ Login វិញដោយស្វ័យប្រវត្ត
header("Location: login.php");
exit();
?>