<?php

// Déclaration de l'espace de noms pour organiser le code et éviter les conflits de noms
namespace Sc0rpi0V\Components;

// Définition de la classe ButtonIconComponent qui étend la classe TokenComponent
class ButtonIconComponent extends TokenComponent
{
    // Déclaration de la propriété privée iconClass qui stocke la classe CSS de l'icône (par exemple "fa fa-home")
    private string $iconClass = '';

    // Méthode publique pour définir la classe CSS de l'icône
    public function setIconClass(string $iconClass): void
    {
        // Assigne la classe CSS de l'icône à la propriété iconClass
        $this->iconClass = $iconClass;
    }

    // Méthode publique pour obtenir la classe CSS de l'icône
    public function getIconClass(): string
    {
        // Retourne la classe CSS de l'icône
        return $this->iconClass;
    }

    // Méthode publique pour générer le code HTML (markup) pour l'élément icône
    public function getMarkup(): string
    {
        // Vérifie si la classe de l'icône est vide (si aucune classe d'icône n'a été définie)
        // Si c'est le cas, retourne une chaîne vide (pas d'élément HTML généré)
        if (empty($this->iconClass)) {
            return '';
        }

        // Définit la balise HTML comme étant <i> (typiquement utilisée pour les icônes)
        $this->setTagName('i');

        // Ajoute l'attribut 'class' avec la classe CSS de l'icône
        $this->addAttribute('class', $this->iconClass);

        // Appelle la méthode getMarkup() de la classe parente pour générer et retourner le code HTML final
        return parent::getMarkup();
    }
}
