<?php
// CONFIGURATION
$to = "Jbryoparbrise@gmail.com"; // Adresse de réception
$subject = "📩 Nouveau message depuis le site JBR YO-PARBRISE";

// Récupération des données du formulaire
$nom = htmlspecialchars($_POST['nom']);
$email = htmlspecialchars($_POST['email']);
$tel = htmlspecialchars($_POST['tel']);
$message = htmlspecialchars($_POST['message']);

// Validation de base
if (empty($nom) || empty($email) || empty($tel) || empty($message)) {
    echo "<p>⚠️ Veuillez remplir tous les champs.</p>";
    exit;
}

// Construction du contenu de l'e-mail
$body = "
Nouveau message reçu depuis le site JBR YO-PARBRISE :

Nom : $nom
E-mail : $email
Téléphone : $tel

Message :
$message
";

// En-têtes de l'e-mail
$headers = "From: $nom <$email>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=utf-8\r\n";

// Envoi du mail
if (mail($to, $subject, $body, $headers)) {
    echo "<h2>✅ Merci $nom !</h2><p>Votre message a bien été envoyé. Nous vous recontacterons très vite.</p>";
    echo "<a href='index.html'>⬅️ Retour au site</a>";
} else {
    echo "<p>❌ Une erreur est survenue. Merci de réessayer plus tard.</p>";
}
?>
