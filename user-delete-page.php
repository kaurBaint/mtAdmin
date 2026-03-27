<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Account Delete Form</title>
   
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
</head>
<body>

  <div class="container">
    <h3 class="center-align">Delete Account Form</h3>
    
    <form class="col s12" action="delete-user.php">
      <div class="row">
        <div class="input-field col s12">
          <input name="name" id="name" type="text" class="validate">
          <label for="name">Name</label>
        </div> 
      <div class="row">
        <div class="input-field col s12">
          <input  name="phone" id="phone" type="number" class="validate">
          <label for="phone">Phone</label>
        </div>
      </div>
      
      <!--<div class="row">-->
      <!--  <div class="input-field col s12">-->
      <!--    <textarea id="message" class="materialize-textarea"></textarea>-->
      <!--    <label for="message">Message</label>-->
      <!--  </div>-->
      <!--</div>-->
      
      <button class="btn waves-effect waves-light" type="submit" name="action">Submit
        <!--<i class="material-icons right">send</i>-->
      </button>
    </form>
  </div>

  <!-- Materialize JavaScript -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>
