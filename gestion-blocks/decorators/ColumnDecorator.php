<?php

namespace Sc0rpi0V\Decorators;

class ColumnDecorator implements StyleDecorator
{
    // Propriété pour stocker le nombre de colonnes
    private int $columns = 1;

    // Constructeur pour initialiser le nombre de colonnes
    public function __construct(int $columns)
    {
        $this->columns = $columns;
    }

    // Méthode qui retourne la classe CSS pour définir le nombre de colonnes dans une grille
    public function getClassName(): string
    {
        // Tableau associatif qui mappe le nombre de colonnes à des classes CSS Tailwind pour les grilles
        $columnsClasses = [
            2 => 'grid-cols-2',
            3 => 'grid-cols-3',
            4 => 'grid-cols-4',
            5 => 'grid-cols-5',
            6 => 'grid-cols-6',
            7 => 'grid-cols-7',
            8 => 'grid-cols-8',
            9 => 'grid-cols-9',
            10 => 'grid-cols-10',
            11 => 'grid-cols-11',
            12 => 'grid-cols-12',
        ];

        $className = '';

        // Si le nombre de colonnes existe dans le tableau $columnsClasses, applique la classe correspondante
        if (array_key_exists($this->columns, $columnsClasses)) {
            $className = $columnsClasses[$this->columns];
            // On ajoute 'grid' à la classe pour activer le mode grid de Tailwind CSS
            $className .= ' grid';
        }

        return $className; // Retourne la classe CSS appropriée
    }
}
