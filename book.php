<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect form data safely
    $full_name  = htmlspecialchars($_POST['full_name'] ?? '');
    $contact_no = htmlspecialchars($_POST['contact_no'] ?? '');
    $pickup     = htmlspecialchars($_POST['pickup'] ?? '');
    $drop       = htmlspecialchars($_POST['drop'] ?? '');
    $date       = htmlspecialchars($_POST['date'] ?? '');
    $vehicle    = htmlspecialchars($_POST['vehicle'] ?? '');
    $trip       = htmlspecialchars($_POST['trip'] ?? '');

    // WhatsApp number (remove + sign)
    $whatsapp_number = "917836830879";

    // Create message
    $message = "🚖 *New Cab Booking Request* %0A%0A";
    $message .= "👤 Name: $full_name %0A";
    $message .= "📞 Contact: $contact_no %0A";
    $message .= "📍 Pickup: $pickup %0A";
    $message .= "📍 Drop: $drop %0A";
    $message .= "📅 Date: $date %0A";
    $message .= "🚗 Vehicle: $vehicle %0A";
    $message .= "🛣 Trip Type: $trip %0A";

    // Redirect to WhatsApp
    header("Location: https://wa.me/$whatsapp_number?text=$message");
    exit();
}
?>