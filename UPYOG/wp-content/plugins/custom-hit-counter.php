<?php
/*
Plugin Name: CHC Hit Counter
Description: Tracks unique IPs once every 24 hours and shows a fixed total visitor count.
Version: 1.1
Author: Your Name
*/

// -----------------------------------------------------------------------------
// 1. Create database table on activation
// -----------------------------------------------------------------------------
function chc_create_hit_counter_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'hit_counter';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id INT NOT NULL AUTO_INCREMENT,
        ip_address VARCHAR(45) NOT NULL,
        last_visit DATETIME NOT NULL,
        PRIMARY KEY (id),
        UNIQUE KEY ip_address (ip_address)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
}
register_activation_hook( __FILE__, 'chc_create_hit_counter_table' );

// -----------------------------------------------------------------------------
// 2. Track each visitor only once every 24 hours
// -----------------------------------------------------------------------------
function chc_track_visitor() {
    global $wpdb;
    $table_name   = $wpdb->prefix . 'hit_counter';
    $ip_address   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( $_SERVER['REMOTE_ADDR'] ) : '';
    $current_time = current_time( 'mysql' );

    if ( empty( $ip_address ) ) {
        return;
    }

    $existing = $wpdb->get_row(
        $wpdb->prepare( "SELECT * FROM $table_name WHERE ip_address = %s", $ip_address )
    );

    if ( $existing ) {
        $last_visit = strtotime( $existing->last_visit );
        $now        = strtotime( $current_time );

        // Update if 24 hours have passed
        if ( ( $now - $last_visit ) >= 86400 ) {
            $wpdb->update(
                $table_name,
                array( 'last_visit' => $current_time ),
                array( 'ip_address' => $ip_address )
            );
        }
    } else {
        // New visitor
        $wpdb->insert(
            $table_name,
            array(
                'ip_address' => $ip_address,
                'last_visit' => $current_time
            )
        );
    }
}
add_action( 'init', 'chc_track_visitor' );

// -----------------------------------------------------------------------------
// 3. Get total unique visitor count as an integer
// -----------------------------------------------------------------------------
function chc_get_visitor_count() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'hit_counter';
    $count      = $wpdb->get_var( "SELECT COUNT(*) FROM $table_name" );
    return (int) $count; // always return integer
}

// -----------------------------------------------------------------------------
// 4. Shortcode to display the fixed visitor count (no animation)
// -----------------------------------------------------------------------------
function chc_display_total_count_plain() {
    $count = chc_get_visitor_count();
    ob_start();
 
    ?>
    <style>
        .counter-container {
            display: block;
            justify-content: center;
            align-items: left;
            margin: 20px 0;
        }
        .total-visitors-counter {
            display: inline-block;
            font-size: 1.5em;
            font-family: 'Courier New', Courier, monospace;
            color: #fff;
            background: #574B73;
            padding: 5px 10px;
            border-radius: 5px;
            text-align: center;
            letter-spacing: 0.1em;
            font-weight: bold;
        }
    </style>
    
    <div class="counter-container">
        <div class="total-visitors-counter">
            <?php echo  $count ; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'chc_total_count', 'chc_display_total_count_plain' );
