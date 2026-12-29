<?php

namespace Sc0rpi0V\Decorators;

class DetailsContentDecorator implements StyleDecorator
{
    // Déclaration des décorateurs pour les différents côtés du padding
    private PaddingLeftDecorator $paddingLeftDecorator;
    private PaddingRightDecorator $paddingRightDecorator;
    private PaddingBottomDecorator $paddingBottomDecorator;

    // Constructeur qui initialise les décorateurs avec des valeurs spécifiques
    public function __construct()
    {
        // Initialisation des décorateurs avec des valeurs de padding spécifiques
        $this->paddingLeftDecorator = new PaddingLeftDecorator('var:preset|spacing|s');
        $this->paddingRightDecorator = new PaddingRightDecorator('var:preset|spacing|s');
        $this->paddingBottomDecorator = new PaddingBottomDecorator('var:preset|spacing|s');
    }

    // Méthode qui retourne la classe CSS composée des différents padding
    public function getClassName(): string
    {
        // Tableau pour stocker les classes CSS générées par les décorateurs
        $classNames = [];

        // Ajout des classes générées pour chaque côté du padding
        $classNames[] = $this->paddingLeftDecorator->getClassName();
        $classNames[] = $this->paddingRightDecorator->getClassName();
        $classNames[] = $this->paddingBottomDecorator->getClassName();

        // Retourne la classe CSS combinée sous forme d'une chaîne séparée par des espaces
        return implode(' ', $classNames);
    }
}
