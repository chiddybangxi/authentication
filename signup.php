<?php 
      
      include 'testdb.php';
?>

<?php 


if(isset($_POST['submit'])){
  $name= filter_input(INPUT_POST, 'user', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
  
 
  
  $email= filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);


  $pass1= filter_input(INPUT_POST, 'pass1', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
  
  $pass2= filter_input(INPUT_POST, 'pass2', FILTER_SANITIZE_FULL_SPECIAL_CHARS);


  $phone= filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_NUMBER_INT);


  if($pass1===$pass2){
    $passr= filter_input(INPUT_POST, 'pass1', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
  }else{
    $errm='password mismatch';
    echo $errm;
  }

  if(!empty($name) && !empty($phone) && !empty($email) && !empty($pass1)){
    $sql= "INSERT INTO register (name, phone, email, password) VALUES ('$name', '$phone', '$email', '$passr')";
    $link=mysqli_connect($server,$user,$pass,$dbname);
    if(mysqli_query($link, $sql)){
        //success
        header('location: successregister.php');

      } else{
        //errpr
        echo 'Error'. mysqli_error($link);
      }
 }


}



?>

<?php include 'nav.php'; ?>




<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST">


  <h2><span class="entypo-login"><i class="fa fa-sign-in"></i></span> Register</h2>

  <input type="text" name="user" class="user" placeholder="ursername" required>
  
  <input type="password" name="pass1"  class="pass"placeholder="password"required>

 
  <input type="password" name="pass2"  class="pass"placeholder="confirm password" required>

 
  <input type="email" name="email" class="pass" placeholder="email" required>

  
  <input type="number" name="phone" class="pass"placeholder="e.g +2348060736270" required>

  <br>
  <input type="submit" value="register" id="reg" name="submit"> 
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
  margin: 20px auto;
  width: 380px;
  height: auto;
}

input {
  padding: 18px;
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

#reg{
    background-color: #e74c3c;
}

input:focus {
  outline-color: rgba(0,0,0,0);
  background: rgba(255,255,255,.95);
  color: #e74c3c;
}

button {
  float:right;
  height: 121px;
  width: 50px;
  border: 0px;
  background: #e74c3c;
  border-radius:7px;
  padding: 10px;
  color:white;
  font-size:22px;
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