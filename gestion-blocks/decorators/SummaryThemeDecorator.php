<?php

namespace Sc0rpi0V\Decorators;

class SummaryThemeDecorator implements StyleDecorator
{
    // Déclaration des décorateurs pour chaque propriété de style
    private BlockGapDecorator $blockGapDecorator;
    private TextFontSizeDecorator $textFontSizeDecorator;
    private FontWeightDecorator $fontWeightDecorator;
    private PaddingTopDecorator $paddingTopDecorator;
    private PaddingBottomDecorator $paddingBottomDecorator;
    private PaddingLeftDecorator $paddingLeftDecorator;
    private PaddingRightDecorator $paddingRightDecorator;

    // Le constructeur initialise les décorateurs avec des valeurs prédéfinies
    public function __construct()
    {
        // Initialisation des décorateurs avec des valeurs spécifiques (par exemple, 'var:preset|spacing|xs')
        $this->blockGapDecorator = new BlockGapDecorator('var:preset|spacing|xs');
        $this->textFontSizeDecorator = new TextFontSizeDecorator('h5');
        $this->fontWeightDecorator = new FontWeightDecorator('700');
        $this->paddingTopDecorator = new PaddingTopDecorator('var:preset|spacing|s');
        $this->paddingBottomDecorator = new PaddingBottomDecorator('var:preset|spacing|s');
        $this->paddingLeftDecorator = new PaddingLeftDecorator('var:preset|spacing|s');
        $this->paddingRightDecorator = new PaddingRightDecorator('var:preset|spacing|xl');
    }

    // La méthode getClassName assemble les classes CSS à partir des décorateurs
    public function getClassName(): string
    {
        // Tableau pour stocker toutes les classes CSS générées
        $classNames = [];

        // Ajout des classes générées par chaque décorateur
        $classNames[] = $this->blockGapDecorator->getClassName();
        $classNames[] = $this->textFontSizeDecorator->getClassName();
        $classNames[] = $this->fontWeightDecorator->getClassName();
        $classNames[] = $this->paddingTopDecorator->getClassName();
        $classNames[] = $this->paddingBottomDecorator->getClassName();
        $classNames[] = $this->paddingLeftDecorator->getClassName();
        $classNames[] = $this->paddingRightDecorator->getClassName();

        // Retourner toutes les classes séparées par un espace
        return implode(' ', $classNames);
    }
}
