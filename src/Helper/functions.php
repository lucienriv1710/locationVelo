<?php

declare(strict_types=1);

/** Affiche une vue dans le layout. */
function render(string $view, array $donnees = []): void
{
    extract($donnees);
    // Démarre la mise en mémoire tampon.
    ob_start();

    // Inclut la vue.
    require __DIR__ . '/../Views/' . $view . '.php';

    // Récupère le contenu de la vue.
    $content = ob_get_clean();

    // Inclut le layout principal.
    require __DIR__ . '/../Views/layout.php';
}

/** Remplit un objet avec un tableau : registration_number → setRegistrationNumber(). */
function hydrate(object $objet, array $ligne): object
{
    foreach ($ligne as $cle => $valeur) {
        $methode = 'set' . str_replace('_', '', ucwords((string) $cle, '_'));
        // Seulement si le setter existe.
        if (method_exists($objet, $methode)) {
            $objet->$methode($valeur);
        }
    }

    return $objet;
}
