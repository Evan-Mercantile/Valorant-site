
<?php 
/*$agents_img=array(
    'gekko'=>'https://images.alphacoders.com/130/thumb-440-1306366.webp',
    'omen'=>'https://cdna.artstation.com/p/assets/images/images/026/295/726/large/m-lee-omen-1.jpg?1588397918',
    'phoenix'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTyfWsokh19EFUDoUzQbjGyt86LTtErLPvpBw&s' );
    
    $agents_desc=array(
        'gekko'=>'gekkogekkogekkogekkogekkogekkogekkogekko',
        'omen'=>'omenomenomenomenomenomenomenomenomenomen',
        'phoenix'=>'phoenixphoenixphoenixphoenixphoenixphoenixphoenix'
    );*/


    $agents=array(
      'gekko'=> array('img'=>'https://images.alphacoders.com/130/thumb-440-1306366.webp','desc'=>"Gekko est un Initiateur dans Valorant. Originaire de Los Angeles, il combat aux côtés de ses petites créatures radiales — Dizzy, Wingman, Thrash et Mosh — qu’il considère comme des partenaires et des amis. Gekko utilise ces compagnons pour aveugler, désorienter, immobiliser ou même poser/défuser le spike grâce à Wingman.Énergique, détendu et très attaché à son équipe, Gekko apporte un style unique basé sur la mobilité, la pression et le jeu en combo avec ses familiers.",'name'=>'Gekko'),
      'omen'=> array('img'=>'https://cdna.artstation.com/p/assets/images/images/026/295/726/large/m-lee-omen-1.jpg?1588397918','desc'=>"Omen est un agent Contrôleur dans Valorant. C’est une présence mystérieuse, presque spectrale, dont personne ne connaît vraiment l’origine. Il manipule les ombres pour semer la confusion : il peut se téléporter sur de courtes distances, plonger des zones entières dans les ténèbres avec ses fumigènes obscurs et même se déplacer à travers la carte grâce à son ultime. Taciturne, insaisissable, Omen est un maître de l’embuscade et du contrôle du terrain.",'name'=>'Omen'),
   'phoenix'=> array('img'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTyfWsokh19EFUDoUzQbjGyt86LTtErLPvpBw&s','desc'=>"Phoenix est un Duelliste dans Valorant. Originaire du Royaume-Uni, il maîtrise le feu grâce à la radionite et adopte un style de jeu agressif basé sur l’initiative. Il lance des boules de feu, crée des murs brûlants pour contrôler l’espace et peut même revenir à la vie temporairement avec son ultime Run It Back. Confiant et impulsif, Phoenix cherche toujours à ouvrir les combats et briller en première ligne.",'name'=>'Phoenix'));
    ?>


<?php /*
<pre>
<?php print_r($agents);?>
</pre>
<?php echo $agents['omen']['desc'];?>*/?>



<div>
    <div id="all">
        <?php //$_Get[agent]recupere le nom de l'agent dans l'url?>
            
        <img src="<?php echo $agents[$_GET['agent']]['img'];?>" alt="blablablableleblebleblublublu" class="def">
            
            <h1 class=desc> <?php echo $agents[$_GET['agent']]['name']; ?> </h1>
           
            
            <h2 class=desc><?php echo $agents[$_GET['agent']]['desc'];?></h2>
            <a href="index.php?page=agents"id="btn-retour"><button>Retour</button></a>
       
        </div>
</div>