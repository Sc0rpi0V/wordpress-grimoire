<?php

namespace Sc0rpi0V\Decorators;

class ButtonWidthDecorator implements StyleDecorator
{
    // Propriété pour stocker la largeur du bouton en pourcentage
    private int $width = 0;

    // Constructeur pour initialiser la largeur du bouton
    public function __construct(int $width)
    {
        $this->width = $width;
    }

    // Méthode qui retourne la classe CSS en fonction de la largeur spécifiée
    public function getClassName(): string
    {
        // Tableau associatif qui mappe les largeurs aux classes Tailwind CSS correspondantes
        $widthClasses = [
            0 => 'flex-none',         // Pas de flex, l'élément occupe seulement son contenu
            25 => 'basis-[25%]',       // 25% de largeur
            50 => 'basis-[50%]',       // 50% de largeur
            75 => 'basis-[75%]',       // 75% de largeur
            100 => 'basis-full',       // 100% de largeur
        ];

        $className = '';

        // Si la largeur spécifiée existe dans le tableau $widthClasses, on applique la classe correspondante
        if (array_key_exists($this->width, $widthClasses)) {
            $className = $widthClasses[$this->width];
        }

        return $className; // Retourne la classe CSS appropriée
    }
}
