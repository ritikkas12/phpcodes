<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php 
    if(isset($_POST['uploadfile'])){
         echo "<pre>";
        $file=$_FILES['file_name'];
        print_r($file);

    $name=$_FILES['file_name']['name'];
    $tmp_name=$_FILES['file_name']['tmp_name'];
    $size=$_FILES['file_name']['size'];
    $error=$_FILES['file_name']['error'];
    $type=$_FILES['file_name']['type'];
    $aext=["image/png","image/jpeg"];
        

        if($error === 0){
            if($size <= 1024 * 1024 * 20){  // 20MB max
                if(in_array($type, $aext)){
                    $upload_dir = 'files/';
                    if(!is_dir($upload_dir)){
                        mkdir($upload_dir, 0755, true);
                    }
                    $destination = $upload_dir . basename($name);
                    if(move_uploaded_file($tmp_name, $destination)){
                        echo "File uploaded successfully!";
                    } else {
                        echo "Failed to move uploaded file.";
                    }
                } else {
                    echo "Invalid file type. Only PNG, JPG, JPEG allowed.";
                }
            } else {
                echo "File too large. Max size is 2MB.";
            }
        } else {
            echo "Error uploading file.";
        }
    }

    ?>
    <form action = "" method = "POST" enctype = "multipart/form-data">
    <label>Enter Your QID</label>
    <input type = "text" name = "QID" value = "" ><br><br>
    <input type = "file" name = "file_name" value = "">
    <input type = "submit" name = "uploadfile" value = "uploadfile">
    </form>

    
</body>
</html>