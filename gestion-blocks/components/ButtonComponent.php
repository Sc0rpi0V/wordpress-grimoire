<?php

// Déclaration de l'espace de noms pour organiser le code et éviter les conflits de noms
namespace Sc0rpi0V\Components;

// Définition de la classe ButtonComponent qui étend la classe TokenComponent
class ButtonComponent extends TokenComponent
{
    // Méthode publique pour définir le type de bouton (ex: "submit", "button", "reset", etc.)
    public function setType(string $type): void
    {
        // Utilise la méthode addAttribute de la classe parente pour ajouter l'attribut 'type' à la balise <button>
        $this->addAttribute('type', $type);
    }

    // Méthode publique pour générer le code HTML (markup) pour l'élément bouton
    public function getMarkup(): string
    {
        // Définit le nom de la balise HTML du composant comme étant 'button'
        $this->setTagName('button');

        // Appelle la méthode getMarkup() de la classe parente pour générer le code HTML final
        return parent::getMarkup();
    }
}
