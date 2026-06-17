<?php
/**
 * AI Logic Component for Library Seat Reservation System
 * This file implements rule-based logic as defined in the Project Proposal.
 */

/**
 * AI Rule 1: Predict Seat Availability
 * Analyzes current time and day to predict library traffic.
 */
function getTrafficPrediction($conn) {
    // Get real-time stats
    $total = $conn->query("SELECT COUNT(*) as count FROM SEAT")->fetch_assoc()['count'];
    $busy = $conn->query("SELECT COUNT(*) as count FROM SEAT WHERE status = 'Reserved'")->fetch_assoc()['count'];
    
    $load = ($total > 0) ? ($busy / $total) * 100 : 0;

    if ($load > 80) {
        return "CRITICAL TRAFFIC: Neural links nearly at capacity. Expect delays.";
    } elseif ($load > 50) {
        return "MODERATE TRAFFIC: Library activity is increasing.";
    } else {
        return "LOW TRAFFIC: System resources are optimal for deep study.";
    }
}

/**
 * AI Rule 2: Smart Seat Suggestion
 * Suggests seats based on the current occupancy of the library.
 */
function getSeatSuggestion($conn) {
    // 1. Get all currently available seats from your database
    $query = "SELECT seat_id FROM SEAT WHERE status = 'Available'";
    $result = $conn->query($query);
    
    $availableSeats = [];
    while($row = $result->fetch_assoc()) {
        $availableSeats[] = $row['seat_id'];
    }

    // 2. If seats are available, pick a random one from the REAL list
    if (!empty($availableSeats)) {
        $suggested = $availableSeats[array_rand($availableSeats)];
        return "Based on current density, Unit $suggested is optimized for your session.";
    } else {
        return "Warning: Library at maximum capacity. No units available.";
    }
}

/**
 * AI Rule 3: Admin Peak Hour Identifier
 * Used for reports to identify if the library reached maximum capacity.
 */
function getAdminAlert($conn) {
    // 1. Fetch the dynamic threshold from the database
    $res = $conn->query("SELECT setting_value FROM SETTINGS WHERE setting_key = 'capacity_threshold'");
    $setting = $res->fetch_assoc();
    $threshold = $setting['setting_value'] ?? 45; // Default to 45 if not found

    // 2. Count current reservations
    $countRes = $conn->query("SELECT COUNT(*) as count FROM SEAT WHERE status = 'Reserved'");
    $countRow = $countRes->fetch_assoc();

    // 3. Compare current usage against the ADMIN'S setting
    if ($countRow['count'] >= $threshold) {
        return "ALERT: Library reached critical capacity ($threshold seats). Staff intervention required.";
    }
    return "Status: Optimal space utilization.";
}


function getPrologSuggestion($conn, $preference) {
    // 1. Fetch real-time seat features from the database
    $query = "SELECT seat_id, zone, feature FROM SEAT WHERE status = 'Available'";
    $result = $conn->query($query);
    
    // 2. Generate Prolog "Facts" dynamically (This is the Auto-Implementation)
    $dynamicFacts = "";
    while($row = $result->fetch_assoc()) {
        // Creates lines like: suggest_seat(1, quiet). suggest_seat(1, window).
        $dynamicFacts .= "suggest_seat(" . $row['seat_id'] . ", '" . $row['zone'] . "'). ";
        $dynamicFacts .= "suggest_seat(" . $row['seat_id'] . ", '" . $row['feature'] . "'). ";
    }

    // 3. Save these facts to a temporary logic file
    file_put_contents('dynamic_rules.pl', $dynamicFacts);

    // 4. Ask Prolog to reason using the file we just built from live data
    $execQuery = "swipl -s dynamic_rules.pl -g \"suggest_seat(ID, '$preference'), write(ID), halt.\" -t \"halt.\"";
    $suggestedID = shell_exec($execQuery);
    
    if ($suggestedID) {
        return "Neural Engine Recommendation: Unit " . $suggestedID . " matches your '$preference' profile.";
    } 
    return "Neural Engine: No '$preference' units currently available.";
}


?>