<?php

namespace Sc0rpi0V\Decorators;

class IsStyleCptsDecorator implements StyleDecorator
{
    public function getClassName(): string
    {
        // Initialisation des classes CSS de base
        $classNames = 'is-style-cpts aspect-[1/1.7] w-full';

        // Définition des styles pour les éléments span à l'intérieur
        $classNames .=
            ' [&_span]:bg-gradient-to-t [&_span]:from-secondary-500 [&_span]:from-8%';

        // Définition des autres styles de transition pour le span
        $classNames .= ' [&_span]:via-transparent [&_span]:via-20%';

        // Définition de la position absolue du span pour le superposer à d'autres éléments
        $classNames .=
            ' [&_span]:absolute [&_span]:w-full [&_span]:h-full [&_span]:z-10 [&_span]:opacity-[0.3]';

        // Styles pour les éléments avec la classe "is-style-outline" pour centrer le contenu
        $classNames .=
            ' [&_.is-style-outline]:justify-center [&_.is-style-outline]:flex';

        // Application d'un style supplémentaire pour les éléments suivant un élément avec la classe "is-style-outline"
        $classNames .=
            ' [&_p_+_.is-style-outline]:mt-xs [&_p_+_.is-style-outline]:before:before-hover';

        // Définition des styles pour l'élément avec la classe "inner-container"
        $classNames .=
            ' [&_[class*="inner-container"]_>_.wp-block-group]:w-full [&_[class*="inner-container"]_>_.wp-block-group_>_*]:w-full';

        // Application de styles pour l'élément "inner-container", y compris les tailles et le padding
        $classNames .=
            ' [&_[class*="inner-container"]]:w-full [&_[class*="inner-container"]]:h-full [&_[class*="inner-container"]]:z-20 [&_[class*="inner-container"]]:p-m';

        // Styles pour aligner les éléments à la fin dans le "inner-container"
        $classNames .=
            ' [&_[class*="inner-container"]]:flex [&_[class*="inner-container"]]:items-end';

        return $classNames;
    }
}
