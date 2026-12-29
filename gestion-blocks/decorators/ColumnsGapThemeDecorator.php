<?php

namespace Sc0rpi0V\Decorators;

class ColumnsGapThemeDecorator implements StyleDecorator
{
    // Propriété pour stocker le nombre de colonnes
    private int $columnCount;

    // Constructeur pour initialiser le nombre de colonnes
    public function __construct(int $columnCount)
    {
        $this->columnCount = $columnCount;
    }

    // Méthode qui retourne la classe CSS correspondant à l'espacement entre les colonnes
    public function getClassName(): string
    {
        // Tableau associatif qui mappe le nombre de colonnes à des classes CSS de gap (espacement entre les colonnes)
        $columnCount = [
            1 => '', // Pas d'espacement pour une seule colonne
            2 => 'gap-l md:gap-2xl lg:gap-4xl', // Espacement pour 2 colonnes, avec des variations selon la taille de l'écran
            3 => 'gap-l', // Espacement pour 3 colonnes
            4 => 'gap-l', // Espacement pour 4 colonnes
            5 => 'gap-l', // Espacement pour 5 colonnes
            6 => 'gap-l', // Espacement pour 6 colonnes
        ];

        // Retourne la classe correspondante pour le nombre de colonnes, ou une chaîne vide si le nombre de colonnes n'est pas défini
        return $columnCount[$this->columnCount] ?? '';
    }
}
