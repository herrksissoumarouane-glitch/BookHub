<?php 
$f = fopen("/Applications/XAMPP/xamppfiles/htdocs/cours/nomfichier","r");
 
if(file_exists("/Applications/XAMPP/xamppfiles/htdocs/cours/nomfichier")){
    echo "le fichier existe";
    $f = fopen("/Applications/XAMPP/xamppfiles/htdocs/cours/nomfichier","r");
    echo " le fichier et ouvert";
    #la lecture
    echo fread($f,filesize("/Applications/XAMPP/xamppfiles/htdocs/cours/nomfichier"));
    file(); #retourner une tableau de continue de fichier
    file_get_contents(); #la meme
    fstat();
    fgets();#retourne une seul ligne et si tu va entre le parametre deuxieme
    fgetc(); #retourne une seul character
    readfile(); # returner le contenu du fichier
    #l'ecriture
    fwrite($f,"dsfsd\nfsdsd",5); #il doit open avec soit mode a ou mode w , il ecrire normal
    fputs();
    file_put_contents();
    filetype(); 
    #la fermeture de fichier
    
    fclose($f);
}
else {
    echo "fichier pas existe";
}


?>