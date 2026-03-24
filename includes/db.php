<?php
require_once 'config.php';

// Create database connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Function to safely run SQL queries with prepared statements
function db_query($sql, $params = [], $types = '') {
    global $conn;
    
    $stmt = mysqli_prepare($conn, $sql);
    
    if (!$stmt) {
        die("Query preparation failed: " . mysqli_error($conn));
    }
    
    if (!empty($params)) {
        // Automatically determine parameter types if not provided
        if (empty($types)) {
            $types = '';
            foreach ($params as $param) {
                if (is_int($param)) {
                    $types .= 'i';  // integer
                } elseif (is_float($param)) {
                    $types .= 'd';  // double
                } elseif (is_string($param)) {
                    $types .= 's';  // string
                } else {
                    $types .= 'b';  // blob
                }
            }
        }
        
        // Bind parameters
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    
    // Execute statement
    if (!mysqli_stmt_execute($stmt)) {
        die("Query execution failed: " . mysqli_stmt_error($stmt));
    }
    
    // Get result
    $result = mysqli_stmt_get_result($stmt);
    
    // Close statement
    mysqli_stmt_close($stmt);
    
    return $result;
}

// Function to get a single row
function db_fetch_row($sql, $params = [], $types = '') {
    $result = db_query($sql, $params, $types);
    return mysqli_fetch_assoc($result);
}

// Function to get multiple rows
function db_fetch_all($sql, $params = [], $types = '') {
    $result = db_query($sql, $params, $types);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Function to get the number of rows
function db_num_rows($sql, $params = [], $types = '') {
    $result = db_query($sql, $params, $types);
    return mysqli_num_rows($result);
}

// Function to insert data and return the last insert ID
function db_insert($sql, $params = [], $types = '') {
    global $conn;
    
    db_query($sql, $params, $types);
    return mysqli_insert_id($conn);
}

// Function to update data and return the number of affected rows
function db_update($sql, $params = [], $types = '') {
    global $conn;
    
    db_query($sql, $params, $types);
    return mysqli_affected_rows($conn);
}

// Function to delete data and return the number of affected rows
function db_delete($sql, $params = [], $types = '') {
    global $conn;
    
    db_query($sql, $params, $types);
    return mysqli_affected_rows($conn);
}
?>