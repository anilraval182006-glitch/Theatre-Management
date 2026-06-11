<?php
session_start();
include("../conn.php");

if(isset($_POST['add_movie'])){

    // Get form data safely
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $genre    = mysqli_real_escape_string($conn, $_POST['genre']);
    $language = mysqli_real_escape_string($conn, $_POST['language']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);
    $status   = mysqli_real_escape_string($conn, $_POST['status']);

    // Image upload
    if(isset($_FILES['movie_img']) && $_FILES['movie_img']['error'] == 0){

        $img_name = $_FILES['movie_img']['name'];
        $img_tmp  = $_FILES['movie_img']['tmp_name'];

        // Unique filename
        $img_name_new = time() . '_' . $img_name;

        $target_dir = "../movie_img/";
        $target_file = $target_dir . $img_name_new;

        if(move_uploaded_file($img_tmp, $target_file)){

            $sql = "INSERT INTO movies (name, genre, duration, poster, language, status) 
                    VALUES ('$name','$genre','$duration','$img_name_new','$language','$status')";

            if(mysqli_query($conn, $sql)){
                echo "<script>alert('Movie added successfully'); window.location='admin_pannal.php';</script>";
            } else {
                echo "Database Error: " . mysqli_error($conn);
            }

        } else {
            echo "Image upload failed!";
        }

    } else {
        echo "Please select an image!";
    }
}
?>