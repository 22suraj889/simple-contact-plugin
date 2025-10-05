<?php
/*
Plugin Name: Simple Contact Plugin
Plugin URI: https://example.com/simple-contact-plugin
Description: A simple contact form plugin using shortcode and wp_mail().
Version: 1.0
Author: Your Name
Author URI: https://example.com
License: GPL2
*/
// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) exit;

// Shortcode function
function scp_contact_form_shortcode() {
    ob_start();

    if ( isset( $_POST['scp_submit'] ) ) {
        $name    = sanitize_text_field( $_POST['scp_name'] );
        $email   = sanitize_email( $_POST['scp_email'] );
        $message = sanitize_textarea_field( $_POST['scp_message'] );

        $to      = get_option( 'admin_email' );
        $subject = "New Contact Form Message from $name";
        $body    = "Name: $name\nEmail: $email\n\nMessage:\n$message";
        $headers = array( 'Content-Type: text/plain; charset=UTF-8', "From: $name <$email>" );

        if ( wp_mail( $to, $subject, $body, $headers ) ) {
            echo '<p style="color:green;">Thank you for contacting us!</p>';
        } else {
            echo '<p style="color:red;">There was a problem sending your message.</p>';
        }
    }

    ?>
    <form method="post" class="scp-contact-form" style="max-width:400px;">
        <p><input type="text" name="scp_name" placeholder="Your Name" required style="width:100%; padding:8px;"></p>
        <p><input type="email" name="scp_email" placeholder="Your Email" required style="width:100%; padding:8px;"></p>
        <p><textarea name="scp_message" placeholder="Your Message" required style="width:100%; padding:8px;"></textarea></p>
        <p><button type="submit" name="scp_submit" style="padding:10px 20px; background:#0073aa; color:white; border:none; cursor:pointer;">Send</button></p>
    </form>
    <?php

    return ob_get_clean();
}
add_shortcode( 'simple_contact', 'scp_contact_form_shortcode' );
