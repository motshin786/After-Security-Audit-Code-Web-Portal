<?php
/*
Template Name: User Profile with Email OTP
*/
ob_start();
get_header();

if (!is_user_logged_in()) {
    wp_redirect(wp_login_url());
    exit;
}

$user_id = get_current_user_id();
$user    = get_userdata($user_id);

/* =========================
   STEP 1: SEND OTP
========================= */
if (isset($_POST['send_otp'])) {

    if (
        !isset($_POST['password_nonce']) ||
        !wp_verify_nonce($_POST['password_nonce'], 'password_step1')
    ) {
        echo '<p style="color:red;">Security error</p>';
    } else {

        $old = sanitize_text_field($_POST['old_password']);
        $new = sanitize_text_field($_POST['new_password']);
        $con = sanitize_text_field($_POST['confirm_password']);

        if (!wp_check_password($old, $user->user_pass, $user_id)) {
            echo '<p style="color:red;">Old password incorrect</p>';
        } elseif ($new !== $con) {
            echo '<p style="color:red;">Passwords do not match</p>';
        } else {

            // ✅ SERVER-SIDE PASSWORD STRENGTH VALIDATION
            $password_pattern = '/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[@_!#$%]).{8,}$/';

            if (!preg_match($password_pattern, $new)) {
                echo '<p style="color:red;">
                Password must be at least 8 characters long and include
                uppercase, lowercase, number, and special character (@ _ ! # $ %).
                </p>';
            } else {

                // ✅ SAVE TEMP PASSWORD (SHORT TIME)
                update_user_meta($user_id, 'temp_new_password', $new);

                // Generate OTP
                $otp = rand(100000, 999999);
                update_user_meta($user_id, 'email_otp', $otp);
                update_user_meta($user_id, 'otp_time', time());
                update_user_meta($user_id, 'otp_sent', 1);

                // Send OTP Email
                wp_mail(
                    $user->user_email,
                    'OTP for Password Change',
                    "Your OTP is: $otp\nThis code is valid for 5 minutes."
                );

                echo '<p style="color:green;">OTP sent to your email.</p>';
            }
        }
    }
}

/* =========================
   STEP 2: VERIFY OTP
========================= */
if (isset($_POST['verify_otp'])) {

    if (
        !isset($_POST['otp_nonce']) ||
        !wp_verify_nonce($_POST['otp_nonce'], 'password_step2')
    ) {
        echo '<p style="color:red;">Security error</p>';
    } else {

        $entered_otp = sanitize_text_field($_POST['entered_otp']);
        $saved_otp  = get_user_meta($user_id, 'email_otp', true);
        $otp_time   = get_user_meta($user_id, 'otp_time', true);

        if ($entered_otp != $saved_otp) {
            echo '<p style="color:red;">Invalid OTP</p>';
        } elseif (time() - $otp_time > 300) {
            echo '<p style="color:red;">OTP expired</p>';
        } else {

            // Get temp password
            $new_password = get_user_meta($user_id, 'temp_new_password', true);

            // Update password (hashed by WP)
            wp_set_password($new_password, $user_id);

            // Cleanup
            delete_user_meta($user_id, 'email_otp');
            delete_user_meta($user_id, 'otp_time');
            delete_user_meta($user_id, 'temp_new_password');
            delete_user_meta($user_id, 'otp_sent');

            // Notify user
            wp_mail(
                $user->user_email,
                'Password Changed Successfully',
                "Hello {$user->user_login},\n\nYour password has been changed successfully.\n\nIf this was not you, please contact support immediately."
            );

            echo '<script>
                alert("Password changed successfully. Please login again.");
                window.location.href = "' . home_url() . '";
            </script>';
            exit;
        }
    }
}
?>

<h2>User Profile</h2>
<p><strong>Username:</strong> <?php echo esc_html($user->user_login); ?></p>
<p><strong>Email:</strong> <?php echo esc_html($user->user_email); ?></p>

<?php if (!get_user_meta($user_id, 'otp_sent', true)) : ?>

<!-- ================= STEP 1 FORM ================= -->
<form method="post">
    <h3>Change Password</h3>

    <input type="password"
           name="old_password"
           placeholder="Old Password"
           required><br><br>

    <input type="password"
           name="new_password"
           placeholder="New Password"
           required
           pattern="^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[@_!#$%]).{8,}$"
           title="Password must be 8+ chars with A–Z, a–z, 0–9 and @ _ ! # $ %"><br><br>

    <input type="password"
           name="confirm_password"
           placeholder="Confirm Password"
           required
           pattern="^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[@_!#$%]).{8,}$"
           title="Password must be 8+ chars with A–Z, a–z, 0–9 and @ _ ! # $ %"><br><br>

    <?php wp_nonce_field('password_step1', 'password_nonce'); ?>
    <input type="submit" name="send_otp" value="Send OTP">
</form>

<?php else : ?>

<!-- ================= STEP 2 FORM ================= -->
<form method="post">
    <h3>Enter Email OTP</h3>

    <input type="number"
           name="entered_otp"
           placeholder="Enter OTP"
           required><br><br>

    <?php wp_nonce_field('password_step2', 'otp_nonce'); ?>
    <input type="submit" name="verify_otp" value="Verify OTP">
</form>

<?php endif; ?>

<?php get_footer(); ?>
