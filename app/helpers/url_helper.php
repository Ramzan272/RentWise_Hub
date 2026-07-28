<?php
/**
 * Simple page redirect helper
 * Example: redirect('admin/dashboard') redirects to http://localhost/RentWise/admin/dashboard
 */
function redirect($page) {
    header('location: ' . URLROOT . '/' . $page);
    exit();
}
