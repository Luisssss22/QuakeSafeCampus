<?php
/**
 * Helper Functions
 * Utility functions used throughout the application
 */

function formatDate($date, $format = 'Y-m-d H:i:s') {
    if (empty($date)) return '';
    return date($format, strtotime($date));
}

function timeAgo($datetime) {
    $time = strtotime($datetime);
    $time_diff = time() - $time;
    
    if ($time_diff < 60) {
        return 'just now';
    } elseif ($time_diff < 3600) {
        $minutes = floor($time_diff / 60);
        return $minutes . ' minute' . ($minutes > 1 ? 's' : '') . ' ago';
    } elseif ($time_diff < 86400) {
        $hours = floor($time_diff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($time_diff < 604800) {
        $days = floor($time_diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return date('M d, Y', $time);
    }
}

function getStatusBadgeClass($status) {
    $classes = [
        'safe' => 'badge-success',
        'unaccounted' => 'badge-warning',
        'injured' => 'badge-danger',
        'missing' => 'badge-danger',
        'scheduled' => 'badge-info',
        'active' => 'badge-primary',
        'completed' => 'badge-success',
        'cancelled' => 'badge-secondary'
    ];
    
    return $classes[$status] ?? 'badge-secondary';
}

function exportToCSV($data, $filename, $headers = []) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    if (!empty($headers)) {
        fputcsv($output, $headers);
    }
    
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    
    fclose($output);
    exit();
}

function uploadFile($file, $allowed_types = ['csv']) {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('File upload error');
    }
    
    if ($file['size'] > UPLOAD_MAX_SIZE) {
        throw new Exception('File size exceeds maximum allowed size');
    }
    
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($file_ext, $allowed_types)) {
        throw new Exception('Invalid file type. Allowed types: ' . implode(', ', $allowed_types));
    }
    
    $new_filename = uniqid() . '_' . basename($file['name']);
    $upload_path = UPLOAD_DIR . $new_filename;
    
    if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
        throw new Exception('Failed to move uploaded file');
    }
    
    return $upload_path;
}
