<?php

// Déclaration de l'espace de noms pour organiser le code et éviter les conflits de noms
namespace Sc0rpi0V\Components;

// Définition de la classe ButtonsComponent qui étend la classe TokenComponent
class ButtonsComponent extends TokenComponent
{
    // Méthode publique pour générer le code HTML (markup) pour l'élément contenant les boutons
    public function getMarkup(): string
    {
        // Ajoute une classe CSS à l'élément courant
        // Cette classe définit un style flexible pour les boutons (colonnes sur petit écran, lignes sur grand écran, etc.)
        $this->addClass(
            'wp-block-buttons flex flex-col md:flex-row items-start gap-7'
        );

        // Appelle la méthode getMarkup() de la classe parente pour générer le code HTML final
        return parent::getMarkup();
    }
}
