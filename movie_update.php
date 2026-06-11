<?php
session_start();
include("../conn.php");

if(isset($_POST['update_movie'])){

    // Get form data
    $id       = $_POST['movie_id'];
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $genre    = mysqli_real_escape_string($conn, $_POST['genre']);
    $language = mysqli_real_escape_string($conn, $_POST['language']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);
    $status   = mysqli_real_escape_string($conn, $_POST['status']);

    // Pehle old image fetch karo
    $old_query = mysqli_query($conn, "SELECT poster FROM movies WHERE id='$id'");
    $old_data  = mysqli_fetch_assoc($old_query);
    $old_image = $old_data['poster'];

    // Check new image upload hua ya nahi
    if(isset($_FILES['movie_img']) && $_FILES['movie_img']['error'] == 0){

        $img_name = $_FILES['movie_img']['name'];
        $img_tmp  = $_FILES['movie_img']['tmp_name'];

        // Unique filename
        $new_img_name = time() . '_' . $img_name;
        $target_dir = "../movie_img/";
        $target_file = $target_dir . $new_img_name;

        // Upload new image
        if(move_uploaded_file($img_tmp, $target_file)){

            // Old image delete (optional but recommended)
            if(!empty($old_image) && file_exists($target_dir.$old_image)){
                unlink($target_dir.$old_image);
            }

            // Update with new image
            $sql = "UPDATE movies SET 
                        name='$name',
                        genre='$genre',
                        duration='$duration',
                        poster='$new_img_name',
                        language='$language',
                        status='$status'
                    WHERE id='$id'";

        } else {
            echo "Image upload failed!";
            exit;
        }

    } else {
        // No new image → keep old image
        $sql = "UPDATE movies SET 
                    name='$name',
                    genre='$genre',
                    duration='$duration',
                    language='$language',
                    status='$status'
                WHERE id='$id'";
    }

    // Execute query
    if(mysqli_query($conn, $sql)){
        echo "<script>
                alert('Movie updated successfully');
                window.location='../admin/admin_pannal.php';
              </script>";
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>