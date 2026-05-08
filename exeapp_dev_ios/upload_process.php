<?php

if (isset($_POST['submit'])) {

    // Create folders if not exist
    if (!file_exists('uploads/images')) {
        mkdir('uploads/images', 0777, true);
    }

    if (!file_exists('uploads/multiple')) {
        mkdir('uploads/multiple', 0777, true);
    }

    if (!file_exists('uploads/pdfs')) {
        mkdir('uploads/pdfs', 0777, true);
    }

    // ================= SINGLE IMAGE =================
    if ($_FILES['single_image']['name'] != "") {

        $single_name = time() . "_" . basename($_FILES['single_image']['name']);
        $target_path = "uploads/images/" . $single_name;

        move_uploaded_file($_FILES['single_image']['tmp_name'], $target_path);
    }

    // ================= MULTIPLE IMAGES =================
    if (!empty($_FILES['multiple_images']['name'][0])) {

        foreach ($_FILES['multiple_images']['name'] as $key => $value) {

            $new_name = time() . "_" . basename($value);
            $target_path = "uploads/multiple/" . $new_name;

            move_uploaded_file($_FILES['multiple_images']['tmp_name'][$key], $target_path);
        }
    }

    // ================= PDF FILE =================
    if ($_FILES['pdf_file']['name'] != "") {

        $file_type = $_FILES['pdf_file']['type'];

        if ($file_type == "application/pdf") {

            $pdf_name = time() . "_" . basename($_FILES['pdf_file']['name']);
            $target_path = "uploads/pdfs/" . $pdf_name;

            move_uploaded_file($_FILES['pdf_file']['tmp_name'], $target_path);

        } else {
            echo "Only PDF files are allowed.";
            exit;
        }
    }

    echo "Files uploaded successfully!";
}

?>