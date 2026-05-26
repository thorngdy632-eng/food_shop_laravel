<?php
session_start();

// ១. ការតភ្ជាប់ទៅកាន់ Database
$conn = new mysqli("localhost", "root", "", "food_shop");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// រៀបចំ Header សម្រាប់ប្រើ SweetAlert2
echo "<!DOCTYPE html>
<html>
<head>
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <style>
        body { font-family: 'Segoe UI', 'Hanuman', sans-serif; }
    </style>
</head>
<body>";

if (isset($_POST['update_profile'])) {
    $user_id = $_SESSION['user_id'];
    $fullname = $_POST['fullname'];
    $bio = $_POST['bio'];
    $old_password = $_POST['old_password']; // លេខសម្ងាត់ចាស់
    $new_password = $_POST['new_password']; // លេខសម្ងាត់ថ្មី

    // ទាញយកទិន្នន័យបច្ចុប្បន្ន
    $query = "SELECT password, profile_image FROM users WHERE id = '$user_id'";
    $result = $conn->query($query);
    $user = $result->fetch_assoc();

    $image_name = $user['profile_image']; 
    $can_update = true; // លក្ខខណ្ឌសម្រាប់អនុញ្ញាតឱ្យ Update

    // --- ផ្នែកទី ១: ត្រួតពិនិត្យការ Upload រូបភាព ---
    if (!empty($_FILES['profile_image']['name'])) {
        $target_dir = "../assets/profiles/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_extension = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
        $image_name = time() . '_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_file)) {
            if ($user['profile_image'] != 'default.jfif' && file_exists($target_dir . $user['profile_image'])) {
                unlink($target_dir . $user['profile_image']);
            }
        }
    }

    // --- ផ្នែកទី ២: ត្រួតពិនិត្យការប្តូរលេខសម្ងាត់ ---
    // បើអ្នកប្រើប្រាស់ចង់ប្តូរលេខសម្ងាត់ថ្មី (វាយក្នុងប្រអប់ New Password) ទើបយើងទាមទារ Old Password
    if (!empty($new_password)) {
        if (password_verify($old_password, $user['password'])) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $conn->query("UPDATE users SET password = '$hashed_password' WHERE id = '$user_id'");
        } else {
            $can_update = false; // បើលេខសម្ងាត់ចាស់ខុស មិនឱ្យ Update អ្វីទាំងអស់
            echo "<script>
                Swal.fire({
                    title: 'កំហុស!',
                    text: 'លេខសម្ងាត់ចាស់មិនត្រឹមត្រូវទេ! មិនអាចប្តូរលេខសម្ងាត់ថ្មីបានឡើយ។',
                    icon: 'error',
                    confirmButtonColor: '#e74c3c'
                }).then(() => { window.history.back(); });
            </script>";
        }
    }

    // --- ផ្នែកទី ៣: ការរក្សាទុកការប្រែប្រួល ---
    if ($can_update) {
        $sql = "UPDATE users SET fullname = '$fullname', bio = '$bio', profile_image = '$image_name' WHERE id = '$user_id'";
        
        if ($conn->query($sql)) {
            $_SESSION['user_name'] = $fullname;
            $_SESSION['user_bio'] = $bio;
            $_SESSION['user_image'] = $image_name;

            echo "<script>
                Swal.fire({
                    title: 'ជោគជ័យ!',
                    text: 'ព័ត៌មានរបស់អ្នកត្រូវបានធ្វើបច្ចុប្បន្នភាព។',
                    icon: 'success',
                    confirmButtonColor: '#4dff47'
                }).then(() => { window.location.href = '../index.php'; });
            </script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

echo "</body></html>";
$conn->close();
?>