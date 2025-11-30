<?php
/**
 * Project: Splunk-Based Web Brute-Force Detection Pipeline
 * File: wp-config.php - REDACTED FOR SECURITY
 * Description: Database connection settings for the WordPress application.
 */

// ** Database settings - REDACTED FOR SECURITY ** //
define( 'DB_NAME', 'wordpress_db' );
define( 'DB_USER', 'YOUR_DATABASE_USER' );
define( 'DB_PASSWORD', 'YOUR_DATABASE_PASSWORD' ); 
define( 'DB_HOST', 'localhost' );

// ** Unique Authentication Keys and Salts (CRITICAL) ** //
// These values are placeholders and must be generated uniquely for a live site.
define( 'AUTH_KEY',         'put your unique phrase here for security' );
define( 'SECURE_AUTH_KEY',  'put your unique phrase here for security' );
define( 'LOGGED_IN_KEY',    'put your unique phrase here for security' );
// ... [Remaining salts redacted for brevity] ...

// ** Site URL Configuration (Using Static IP for Stability) ** //
// The configuration ensures WordPress links correctly regardless of network DHCP.
define('WP_HOME', 'http://YOUR_STATIC_VM_IP/wordpress');
define('WP_SITEURL', 'http://YOUR_STATIC_VM_IP/wordpress');

/* That’s all, stop editing! Happy publishing. */