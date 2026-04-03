<?php
extract($_POST);

if (isset($name, $email, $mobile, $dob, $btype, $city, $gender)) {

    $con = mysqli_connect("localhost", "root", "", "mini_project");
    $sql = "INSERT INTO `donor`( `d_name`, `d_email`, `d_number`, `d_dob`, `d_btype`, `d_city`, `d_gender`) 
    VALUES ('$name','$email','$mobile','$dob','$btype','$city','$gender')";

    if (mysqli_query($con, $sql)) {
        header("Location: ./register.php?msg=Registered of Donor Successfully");
        exit();
    } else {
        $error = mysqli_error($con);
        header("Location: ./register.php?msg=$error");
        exit();
    }
} else {
    header("Location: ./register.php?msg=Invalid Request!");
    exit();
}
