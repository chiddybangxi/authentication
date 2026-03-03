

<?php
session_start();

 include 'testdb.php';
 if(isset($_POST['submit'])){
  // echo 'tralala';
 $username= filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
 $password= filter_input(INPUT_POST, 'password', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
 $qurey = "SELECT * FROM register WHERE name='$username' AND password='$password'";
 $result=mysqli_query($link , $qurey);

      $count= mysqli_num_rows($result);

      

      if($count>0){

        $_SESSION['name']=$username;

                echo 'oluwani';
        header('location: welcome.php');
      }else{
        echo "invalid username or password";
      }

 }
?>

<?php include 'nav.php'?>


<style>
    /* @import url(http://weloveiconfonts.com/api/?family=entypo); */
@import url(https://fonts.googleapis.com/css?family=Roboto);

/* zocial */
[class*="entypo-"]:before {
  font-family: 'entypo', sans-serif;
}

*,
*:before,
*:after {
  -moz-box-sizing: border-box;
  -webkit-box-sizing: border-box;
  box-sizing: border-box; 
}


h2 {
  color:rgba(255,255,255,.8);
  margin-left:12px;
}

body {
  background: #272125;
  font-family: 'Roboto', sans-serif;
  
}

form {
  position:relative;
  margin: 50px auto;
  width: 380px;
  height: auto;
}

input {
  padding: 16px;
  border-radius:7px;
  border:0px;
  background: rgba(255,255,255,.2);
  display: block;
  margin: 15px;
  width: 300px;  
  color:white;
  font-size:18px;
  height: 54px;
}

input:focus {
  outline-color: rgba(0,0,0,0); 
  background: rgba(255,255,255,.95);
  color: #e74c3c;
}

button {

  height:60px;
  width: 150px;
  border: 0px;
  background: #e74c3c;
  border-radius:5px;
  padding: 10px;
  color:white;
  font-size:22px;
  margin-left: 83px;
  
}



.inputUserIcon {
  position:absolute;
  top:68px;
  right: 80px;
  color:white;
}

.inputPassIcon {
  position:absolute;
  top:136px;
  right: 80px;
  color:white;
}

input::-webkit-input-placeholder {
  color: white;
}

input:focus::-webkit-input-placeholder {
  color: #e74c3c;
}

@media(max-width: 700px){
  form{
    margin-top: 170px;
  }
  input {
  padding: 25px;
  border-radius:5px;
  border:0px;
  background: rgba(255,255,255,.2);
  display: block;
  margin:35px;
  width: 300px;  
  color:white;
  font-size:18px;
  height: 60px;
}
}

</style>




<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'])?>" method="post">
   <h2><span class="entypo-login"><i class="fa fa-sign-in"></i></span> Login</h2>
 
 
  <input type="text" class="user" placeholder="ursername" name="name" required>
 
  <input type="password" class="pass"placeholder="password" name="password" required>

  <button name="submit" class="submit">sign in</button>

  <br><br>

  <p>new user? <a href="signup.php">Register</a> forget password? <a href="forgetpass.php">Reset</p>


</form>

<script>
    
$(".user").focusin(function(){
  $(".inputUserIcon").css("color", "#e74c3c");
}).focusout(function(){
  $(".inputUserIcon").css("color", "white");
});

$(".pass").focusin(function(){
  $(".inputPassIcon").css("color", "#e74c3c");
}).focusout(function(){
  $(".inputPassIcon").css("color", "white");
});
</script>