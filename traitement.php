<?php
	if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nom     = htmlspecialchars(trim($_POST['nom']));
        $prenom  = htmlspecialchars(trim($_POST['prenom']));
        $email   = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $message = htmlspecialchars(trim($_POST['message']));
		
    	$destinataire = "phipsipy@gmail.com";
        $sujet = "Nouveau message depuis la Communauté Chrétienne ETDV.";

        $contenu = "
        <html>
          <body>
            <h2>Message reçu</h2>
            <p><strong>Nom et Prénom:</strong> $nom $prenom</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Message:</strong><br>$message</p>
          </body>
        </html>
        ";

        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From:  $email\r\n";
        $headers .= "Reply-To: $email\r\n";
    
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<p class='infos'>L'adresse e-mail est invalide</p>";
            exit;
        }

        

        if (mail($destinataire, $sujet, $contenu, $headers)) {
            echo "<p class='success'>Votre message a été envoyé avec succès</p>";
        } else {
            echo "<p class='infos'>Une erreur est survenue, veuillez réessayer plus tard</p>";
        }
    }

?>
