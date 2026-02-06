<?php
if ($_SERVER["REQUEST_METHOD"]=="POST"){
    $nom=htmlspecialchars($_POST['nom']);
    $email=htmlspecialchars($_POST['email']);
    $message=htmlspecialchars($_POST['message']);

    $fichier= fopen("messages.txt", "a");
    fwrite($fichier, "Nom: $nom | Email: $email | Message: $message\n");
    fclose($fichier);
    echo"<h3 style='color:green;'> Message bien  enregistré ! </h3>";


if(!empty($nom)&& !empty($email) && !empty(message)){
    $to="rebekabioguerra@gmail.com";
    $subject="Nouveau message";
    $body="Nom: $nom\nEmail: $email\nMessage:\n$message";
    $headers="From: $email";

    if(mail($to, $subject, $body, $headers)){
        echo"<h3 style='color:green;'>Le message a bien été envoyé ! </h3>";
    }else{
        echo"<h3 style='color:red;'> Erreur d'envoi ! </h3>";
    }

}else{
     echo"<h3 style='color:red;'> Veuillez remplir tous les champs! </h3>";
}
}
?>