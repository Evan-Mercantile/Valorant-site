<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>        </title>
            <link rel="stylesheet" href="style.css">
    </head>
        <header>
          <?php include("menu.php");?>
        </header>
    <body>  
      <?php //si le fichier existe alors regarde dans le dossier pages et recuperer le 'nom de la page' .php ?>
      <?php // if (file_exists('pages/'.$_GET['page'].".php"))  include('pages/'.$_GET['page'].".php");?>
      
      <?php
$page = $_GET['page'] ?? 'home'; // default page

if (file_exists("pages/$page.php")) {
    include("pages/$page.php");
} else {
    include("pages/404.php"); // optional
}
?>
      <?php include("footer.php");?>
    </body>

  </html>:::