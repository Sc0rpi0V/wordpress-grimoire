<?php

namespace Sc0rpi0V\Decorators;

class OverrideGutenbergDecorator implements StyleDecorator
{
    private array $block = [];

    // Le constructeur accepte un tableau associatif $block contenant les attributs du bloc
    public function __construct(array $block)
    {
        $this->block = $block;
    }

    public function getClassName(): string
    {
        // Liste pour stocker toutes les classes générées
        $classNames = [];

        // Vérification de la propriété 'verticalAlignment' et application du décorateur si nécessaire
        $verticalAlignment = $this->block['attrs']['verticalAlignment'] ?? '';
        if (!empty($verticalAlignment)) {
            $decorator = new VerticalAlignDecorator($verticalAlignment);
            $classNames[] = $decorator->getClassName();
        }

        // Ajouter les classes de typographie, de couleur, d'espacement, et d'ombre
        $classNames = array_merge($classNames, $this->addTypographyClassNames());
        $classNames = array_merge($classNames, $this->addColorClassNames());
        $classNames = array_merge($classNames, $this->addSpacingClassNames());
        $classNames = array_merge($classNames, $this->addShadowClassNames());

        // Retourne la chaîne des classes CSS séparées par des espaces
        return join(' ', $classNames);
    }

    // Ajouter les classes d'espacement (marges, padding, etc.)
    public function addSpacingClassNames(): array
    {
        $classNames = [];

        // Ajouter les classes liées à l'espacement (gap, margin, padding)
        $classNames = array_merge($classNames, $this->addGapClassNames());
        $classNames = array_merge($classNames, $this->addMarginClassNames());
        $classNames = array_merge($classNames, $this->addPaddingClassNames());

        return $classNames;
    }

    // Ajouter les classes de gap (espacement entre les éléments)
    public function addGapClassNames(): array
    {
        $classNames = [];

        // Gestion de l'espacement entre les blocs (blockGap)
        $blockGap = $this->block['attrs']['style']['spacing']['blockGap'] ?? '';
        if (!empty($blockGap) && is_string($blockGap)) {
            $decorator = new BlockGapDecorator($blockGap);
            $classNames[] = $decorator->getClassName();
        }

        // Gestion des marges supérieures et latérales du gap
        $blockGapTop = $this->block['attrs']['style']['spacing']['blockGap']['top'] ?? '';
        if (!empty($blockGapTop)) {
            $decorator = new BlockGapVerticalDecorator($blockGapTop);
            $classNames[] = $decorator->getClassName();
        }

        $blockGapLeft = $this->block['attrs']['style']['spacing']['blockGap']['left'] ?? '';
        if (!empty($blockGapLeft)) {
            $decorator = new BlockGapHorizontalDecorator($blockGapLeft);
            $classNames[] = $decorator->getClassName();
        }

        return $classNames;
    }

    // Ajouter les classes de marge
    public function addMarginClassNames(): array
    {
        $classNames = [];

        // Gestion des marges
        $marginTop = $this->block['attrs']['style']['spacing']['margin']['top'] ?? '';
        if (!empty($marginTop)) {
            $decorator = new MarginTopDecorator($marginTop);
            $classNames[] = $decorator->getClassName();
        }

        $marginBottom = $this->block['attrs']['style']['spacing']['margin']['bottom'] ?? '';
        if (!empty($marginBottom)) {
            $decorator = new MarginBottomDecorator($marginBottom);
            $classNames[] = $decorator->getClassName();
        }

        $marginLeft = $this->block['attrs']['style']['spacing']['margin']['left'] ?? '';
        if (!empty($marginLeft)) {
            $decorator = new MarginLeftDecorator($marginLeft);
            $classNames[] = $decorator->getClassName();
        }

        $marginRight = $this->block['attrs']['style']['spacing']['margin']['right'] ?? '';
        if (!empty($marginRight)) {
            $decorator = new MarginRightDecorator($marginRight);
            $classNames[] = $decorator->getClassName();
        }

        return $classNames;
    }

    // Ajouter les classes de padding
    public function addPaddingClassNames(): array
    {
        $classNames = [];

        // Gestion du padding
        $paddingTop = $this->block['attrs']['style']['spacing']['padding']['top'] ?? '';
        if (!empty($paddingTop)) {
            $decorator = new PaddingTopDecorator($paddingTop);
            $classNames[] = $decorator->getClassName();
        }

        $paddingBottom = $this->block['attrs']['style']['spacing']['padding']['bottom'] ?? '';
        if (!empty($paddingBottom)) {
            $decorator = new PaddingBottomDecorator($paddingBottom);
            $classNames[] = $decorator->getClassName();
        }

        $paddingLeft = $this->block['attrs']['style']['spacing']['padding']['left'] ?? '';
        if (!empty($paddingLeft)) {
            $decorator = new PaddingLeftDecorator($paddingLeft);
            $classNames[] = $decorator->getClassName();
        }

        $paddingRight = $this->block['attrs']['style']['spacing']['padding']['right'] ?? '';
        if (!empty($paddingRight)) {
            $decorator = new PaddingRightDecorator($paddingRight);
            $classNames[] = $decorator->getClassName();
        }

        return $classNames;
    }

    // Ajouter les classes d'ombre
    public function addShadowClassNames(): array
    {
        $classNames = [];

        // Gestion des ombres
        $shadow = $this->block['attrs']['style']['shadow'] ?? '';
        if (!empty($shadow)) {
            $decorator = new ShadowDecorator($shadow);
            $classNames[] = $decorator->getClassName();
        }

        return $classNames;
    }

    // Ajouter les classes de typographie
    public function addTypographyClassNames(): array
    {
        $classNames = [];

        // Gestion de la taille de la police
        $fontSize = $this->block['attrs']['fontSize'] ?? '';
        if (!empty($fontSize)) {
            $decorator = new TextFontSizeDecorator($fontSize);
            $classNames[] = $decorator->getClassName();
        }

        // Gestion de la famille de la police
        $fontFamily = $this->block['attrs']['fontFamily'] ?? '';
        if (!empty($fontFamily)) {
            $decorator = new FontFamilyDecorator($fontFamily);
            $classNames[] = $decorator->getClassName();
        }

        // Gestion de l'alignement du texte
        $textAlign = $this->block['attrs']['textAlign'] ?? '';
        if (!empty($textAlign)) {
            $decorator = new TextAlignDecorator($textAlign);
            $classNames[] = $decorator->getClassName();
        }

        // Gestion du poids de la police
        $fontWeight = $this->block['attrs']['style']['typography']['fontWeight'] ?? '';
        if (!empty($fontWeight)) {
            $decorator = new FontWeightDecorator($fontWeight);
            $classNames[] = $decorator->getClassName();
        }

        // Gestion de la transformation du texte (majuscule, etc.)
        $textTransform = $this->block['attrs']['style']['typography']['textTransform'] ?? '';
        if (!empty($textTransform)) {
            $decorator = new TextTransformDecorator($textTransform);
            $classNames[] = $decorator->getClassName();
        }

        // Gestion de la décoration du texte (souligné, barré, etc.)
        $textDecoration = $this->block['attrs']['style']['typography']['textDecoration'] ?? '';
        if (!empty($textDecoration)) {
            $decorator = new TextDecorationDecorator($textDecoration);
            $classNames[] = $decorator->getClassName();
        }

        return $classNames;
    }

    // Ajouter les classes de couleur
    public function addColorClassNames(): array
    {
        $classNames = [];

        // Gestion de la couleur du texte
        $textColor = $this->block['attrs']['textColor'] ?? '';
        if (!empty($textColor)) {
            $decorator = new TextColorDecorator($textColor);
            $classNames[] = $decorator->getClassName();
        }

        // Gestion de la couleur de fond
        $backgroundColor = $this->block['attrs']['backgroundColor'] ?? '';
        if (!empty($backgroundColor)) {
            $decorator = new BackgroundColorDecorator($backgroundColor);
            $classNames[] = $decorator->getClassName();
        }

        return $classNames;
    }
}
