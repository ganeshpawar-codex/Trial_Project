<?php 
session_start();
$error ="";

// check login form submission
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if(empty($username) || empty($password)){

    $error = "please fill all the feilds";

    }else if($username == "admin" && $password =="12345"){ 
        // create session
        $_SESSION['username'] = $username;

        // remember username using cookie
        if(isset($_POST['remember'])){
            setcookie("username",$username,time() + (86400*7),"/");
        }
        header("location:dasbord.php");
        exit();
    }else{
        $error = "invalid username or password";
    }
}

// get remembered username
$rememberedUser ="";
if(isset($_COOKIE['username'])){
    $rememberedUser = $_COOKIE['username'];
}
?> 
     <!DOCTYPE html>
     <html lang="en">
     <head>
     <title>Document</title>
     </head>
     <body>
    
     <form method="POST">
         <h1>welcome back</h1>
         <p>to your account </p>

         <label>username : </label>
         <input type ="text" name ="username" value="<?php echo htmlspecialchars($rememberedUser); ?>" placeholder="Enter username"><br><br>
         <label>password :</label>
         <input type ="password" name ="password"><br><br>
         <label>remember me </label>
         <input type="checkbox" name="remember"
         <?php if(isset($_COOKIE['username'])) echo "checked"; ?>>
 

        <input type ="submit"  name ="login" value="login">

     </form>

         <p class="errors">
             <?php echo $error;?>
             </p>
    
     </body>
     </html> 
