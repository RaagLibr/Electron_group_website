<?php
/**
 * Simple Vanilla PHP Contact Form Handler
 */

$form_status = null;
$form_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'contact_submit') {
    // Collect & sanitize fields
    $first_name = isset($_POST['first_name']) ? trim(htmlspecialchars($_POST['first_name'])) : '';
    $last_name  = isset($_POST['last_name'])  ? trim(htmlspecialchars($_POST['last_name']))  : '';
    $email      = isset($_POST['email'])      ? trim(filter_var($_POST['email'], FILTER_SANITIZE_EMAIL)) : '';
    $phone      = isset($_POST['phone'])      ? trim(htmlspecialchars($_POST['phone']))      : '';
    $whatsapp   = isset($_POST['whatsapp'])   ? trim(htmlspecialchars($_POST['whatsapp']))   : '';
    $country    = isset($_POST['country'])    ? trim(htmlspecialchars($_POST['country']))    : '';
    $comment    = isset($_POST['comment'])    ? trim(htmlspecialchars($_POST['comment']))    : '';

    // Validation
    if (empty($first_name) || empty($email)) {
        $form_status = 'danger';
        $form_message = 'Please provide your name and a valid email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_status = 'danger';
        $form_message = 'Please enter a valid email address.';
    } else {
        $form_status = 'success';
        $form_message = 'Thank you, ' . $first_name . '! Your inquiry has been successfully received. Our team will contact you shortly.';
    }
}
?>