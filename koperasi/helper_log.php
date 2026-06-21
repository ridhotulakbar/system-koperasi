<?php
// helper_log.php

if (!function_exists('write_log')) {
    function write_log($conn, $action, $table_name, $record_id = 'NULL', $old_values = 'NULL', $new_values = 'NULL') {
        // Ambil user_id dari session (pastikan saat login $_SESSION['user_id'] sudah disimpan)
        $user_id = $_SESSION['user_id'] ?? 'NULL';
        
        // Ambil IP Address & User Agent (Browser/Perangkat)
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN';
        
        // Escape string untuk keamanan SQL Injection
        $action     = mysqli_real_escape_string($conn, $action);
        $table_name = mysqli_real_escape_string($conn, $table_name);
        $ip_address = mysqli_real_escape_string($conn, $ip_address);
        $user_agent = mysqli_real_escape_string($conn, $user_agent);
        
        // Kondisional jika data JSON atau ID bernilai null / kosong
        $record_id_val = ($record_id !== 'NULL' && $record_id !== null) ? "'".mysqli_real_escape_string($conn, $record_id)."'" : "NULL";
        $old_val       = ($old_values !== 'NULL' && $old_values !== null) ? "'".mysqli_real_escape_string($conn, $old_values)."'" : "NULL";
        $new_val       = ($new_values !== 'NULL' && $new_values !== null) ? "'".mysqli_real_escape_string($conn, $new_values)."'" : "NULL";
        $user_id_val   = ($user_id !== 'NULL' && $user_id !== null) ? "'".mysqli_real_escape_string($conn, $user_id)."'" : "NULL";

        // Query Insert sesuai struktur tabelmu
        $query = "INSERT INTO audit_logs (user_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent) 
                  VALUES ($user_id_val, '$action', '$table_name', $record_id_val, $old_val, $new_val, '$ip_address', '$user_agent')";
        
        mysqli_query($conn, $query);
    }
}
?>