<?php

include 'connect.php';

if(isset($_POST['signup'])){
    $firstname=$_POST['fname'];
    $lastname=$_POST['lname'];
    $email=$_POST['email'];
    $password=$_POST['password'];

    $password=md5($password);
     
    $checkEmail="SELECT * From users where email='$email'";
    $result=$conn->query($checkEmail);
    if($result->num_rows>0){
        echo "Email Addresss Already Exists !";
    }
    else{
        $insertQuery="INSERT INTO users(firstname,lastname,email,password)
                      VALUES('$firstname','$lastname','$email','$password')";
        if($conn->query($insertQuery)==TRUE){
            header("location: start.php");
            exit();
        }
        else{
            echo "Error:".$conn->error;
        }            
    }
}

if(isset($_POST['Login'])){
    $email=$_POST['email'];
    $password=$_POST['password'];
    $password=md5($password);

    $sql="SELECT * FROM users WHERE email='$email' and password='$password'";
    $result=$conn->query($sql);
    if($result->num_rows>0){
        session_start();
        $row=$result->fetch_assoc();
        $_SESSION['email']=$row['email'];
        header("Location: index.php");
        exit();
    }
    else{
        echo "Incorrect Email or Password";
    }
}
?>