<?php
// Process Question Submission
// File: backend/process-question.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Get and Sanitize Input
    $category_id = isset($_POST['category']) ? (int)$_POST['category'] : null;
    $question_title = isset($_POST['title']) ? sanitizeInput($_POST['title']) : 'Sawal (Fatwa Request)'; // Since the new HTML only had one text area, we'll assign a default title if not provided.
    $question_detail = isset($_POST['question']) ? sanitizeInput($_POST['question']) : '';
    $asker_name = isset($_POST['name']) ? sanitizeInput($_POST['name']) : null;
    $asker_contact = isset($_POST['contact']) ? sanitizeInput($_POST['contact']) : null;

    // Basic Validation
    if(empty($question_detail)){
        $_SESSION['error'] = "براہ کرم اپنا سوال درج کریں۔";
        header("Location: " . APP_URL . "/ask-question");
        exit;
    }

    // 2. Generate Unique Tracking ID
    $tracking_id = generateTrackingId();

    // 3. Insert into Database
    try {
        $stmt = $pdo->prepare("INSERT INTO fatwas (tracking_id, question_title, question_detail, asker_name, asker_contact, category_id, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
        
        $stmt->execute([
            $tracking_id,
            $question_title,
            $question_detail,
            $asker_name,
            $asker_contact,
            $category_id
        ]);

        // Success
        $_SESSION['success'] = "آپ کا سوال کامیابی سے موصول ہو گیا ہے۔ آپ کا ٹریکنگ آئی ڈی ہے: " . $tracking_id;
        
        // Optionally, redirect to a generic success page or back with a message
        header("Location: " . APP_URL . "/ask-question?success=1&id=" . $tracking_id);
        exit();

    } catch(PDOException $e) {
        // Error handling
        // Log error in production $e->getMessage()
        $_SESSION['error'] = "سسٹم میں خرابی کے باعث سوال محفوظ نہیں ہو سکا۔ پچھلی سکرین پر واپس جائیں۔";
        header("Location: " . APP_URL . "/ask-question");
        exit;
    }

} else {
    // Not a POST request
    header("Location: " . APP_URL . "/ask-question");
    exit;
}
