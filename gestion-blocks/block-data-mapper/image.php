<?php

// Inclusion des classes nécessaires pour le composant image et ses décorateurs
use Sc0rpi0V\Components\ImageCompoundComponent;
use Sc0rpi0V\Components\InnerHtml;
use Sc0rpi0V\Decorators\AlignDecorator;
use Sc0rpi0V\Decorators\BorderRadiusBottomLeftDecorator;
use Sc0rpi0V\Decorators\BorderRadiusBottomRightDecorator;
use Sc0rpi0V\Decorators\BorderRadiusTopLeftDecorator;
use Sc0rpi0V\Decorators\BorderRadiusTopRightDecorator;
use Sc0rpi0V\Decorators\FloatAlignDecorator;
use Sc0rpi0V\Decorators\TextAlignDecorator;
use Sc0rpi0V\Decorators\BorderColorDecorator;
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator;
use Sc0rpi0V\Decorators\ShadowDecorator;

// Attache un hook pour personnaliser le rendu du bloc "image" de Gutenberg
add_action('render_block_core/image', 'domain_image_render', 10, 3);

/**
 * Fonction pour personnaliser le rendu du bloc image.
 *
 * @param string $blockContent Contenu HTML généré par défaut pour le bloc.
 * @param array  $block        Données du bloc, y compris ses attributs.
 * @return string              Contenu HTML personnalisé.
 */
function domain_image_render(string $blockContent, array $block): string
{
    // Initialisation du composant image principal
    $imageCompoundComponent = new ImageCompoundComponent();

    // Utilisation de InnerHtml pour manipuler le contenu HTML du bloc
    $innerHtml = new InnerHtml();
    $imageElement = $innerHtml->getElement($blockContent, 'img'); // Récupère l'élément <img>
    $figCaptionElement = $innerHtml->getElement($blockContent, 'figcaption'); // Récupère l'élément <figcaption>
    $linkElement = $innerHtml->getElement($blockContent, 'a'); // Récupère un éventuel lien autour de l'image

    // Si aucun élément <img> n'est présent, retourne une chaîne vide
    if (empty($imageElement)) {
        return '';
    }

    // Récupération des attributs <img> (title, src, alt)
    $title = $imageElement->getAttribute('title');
    $src = $imageElement->getAttribute('src');
    $alt = $imageElement->getAttribute('alt') ?? '';

    // Configuration des propriétés de l'image si elles sont définies
    if (!empty($title)) {
        $imageCompoundComponent->getImageComponent()->setTitle($title);
    }
    if (!empty($src)) {
        $imageCompoundComponent->getImageComponent()->setSrc($src);
    }
    if (!empty($alt)) {
        $imageCompoundComponent->getImageComponent()->setAlt($alt);
    }

    // Configuration des dimensions (width et height) si elles sont définies
    if (!empty($block['attrs']['width'])) {
        $imageCompoundComponent
            ->getImageComponent()
            ->addAttribute('width', $block['attrs']['width']);
    }
    if (!empty($block['attrs']['height'])) {
        $imageCompoundComponent
            ->getImageComponent()
            ->addAttribute('height', $block['attrs']['height']);
    }

    // Gestion des bordures arrondies globales et spécifiques
    $borderRadiusGlobal = is_string(
        $block['attrs']['style']['border']['radius'] ?? null
    ) ? $block['attrs']['style']['border']['radius'] : 'media';

    // Applique les décorateurs de bordure pour chaque coin
    $borderRadiusTopRight =
        $block['attrs']['style']['border']['radius']['topRight'] ?? $borderRadiusGlobal;
    $imageCompoundComponent
        ->getImageComponent()
        ->addDecorator(new BorderRadiusTopRightDecorator($borderRadiusTopRight));

    $borderRadiusTopLeft =
        $block['attrs']['style']['border']['radius']['topLeft'] ?? $borderRadiusGlobal;
    $imageCompoundComponent
        ->getImageComponent()
        ->addDecorator(new BorderRadiusTopLeftDecorator($borderRadiusTopLeft));

    $borderRadiusBottomLeft =
        $block['attrs']['style']['border']['radius']['bottomLeft'] ?? $borderRadiusGlobal;
    $imageCompoundComponent
        ->getImageComponent()
        ->addDecorator(new BorderRadiusBottomLeftDecorator($borderRadiusBottomLeft));

    $borderRadiusBottomRight =
        $block['attrs']['style']['border']['radius']['bottomRight'] ?? $borderRadiusGlobal;
    $imageCompoundComponent
        ->getImageComponent()
        ->addDecorator(new BorderRadiusBottomRightDecorator($borderRadiusBottomRight));

    // Ajout de classes CSS personnalisées si spécifiées dans les attributs du bloc
    if (!empty($block['attrs']['className'])) {
        $imageCompoundComponent
            ->getImageComponent()
            ->addClass($block['attrs']['className']);
    }

    // Vérifie si l'image a un style spécifique et ajoute des décorateurs correspondants
    if ($imageCompoundComponent->getImageComponent()->hasClass('is-style-border')) {
        $imageCompoundComponent
            ->getImageComponent()
            ->addDecorator(new BorderColorDecorator('secondary-500'));
        $imageCompoundComponent
            ->getImageComponent()
            ->addDecorator(new ShadowDecorator('var:preset|shadow|light'));
        $imageCompoundComponent->getImageComponent()->addClass('border-[3px]');
    }

    // Toujours afficher l'image comme un élément inline-block
    $imageCompoundComponent->getImageComponent()->addClass('inline-block');

    // Gestion de la mise en page si spécifié
    if (!empty($block['attrs']['style']['layout']['selfStretch']) &&
        $block['attrs']['style']['layout']['selfStretch'] === 'fixed') {
        $flexSize = $block['attrs']['style']['layout']['flexSize'] ?? '';
        $imageCompoundComponent->getFigureComponent()->addClass('flex-none');
        if (!empty($flexSize)) {
            $imageCompoundComponent
                ->getImageComponent()
                ->addAttribute('width', $flexSize);
        }
    }

    // Ajout de classes CSS pour la balise <figure>
    $imageCompoundComponent->getFigureComponent()->addClass('block m-0');

    // Alignement de l'image selon les attributs du bloc
    $align = $block['attrs']['align'] ?? '';
    if (!empty($align)) {
        $imageCompoundComponent
            ->getFigureComponent()
            ->addDecorator(new AlignDecorator($align));
        $imageCompoundComponent
            ->getFigureComponent()
            ->addDecorator(new FloatAlignDecorator($align));
        $imageCompoundComponent
            ->getFigureComponent()
            ->addDecorator(new TextAlignDecorator($align));
    }

    // Si l'alignement est "full", l'image occupe toute la largeur
    if ($align === 'full') {
        $imageCompoundComponent->getImageComponent()->addClass('w-full');
    }

    // Ajoute un contenu à la légende si <figcaption> est présent
    if ($figCaptionElement instanceof DOMElement) {
        $figCaptionContent = '';
        foreach ($figCaptionElement->childNodes as $child) {
            $figCaptionContent .= $figCaptionElement->ownerDocument->saveHTML($child);
        }
        $imageCompoundComponent
            ->getFigCaptionComponent()
            ->addChild($figCaptionContent);
    }

    // Ajout de décorateurs pour les liens si un élément <a> est présent
    if ($linkElement instanceof DOMElement) {
        $link = $linkElement->getAttribute('href');
        $target = $linkElement->getAttribute('target');
        $rel = $linkElement->getAttribute('rel');
        if (!empty($link)) {
            $imageCompoundComponent->getLinkComponent()->setHref($link);
        }
        if (!empty($target)) {
            $imageCompoundComponent->getLinkComponent()->setTarget($target);
        }
        if (!empty($rel)) {
            $imageCompoundComponent->getLinkComponent()->setRel($rel);
        }
    }

    // Applique un décorateur spécifique pour remplacer le comportement par défaut de Gutenberg
    $imageCompoundComponent
        ->getImageComponent()
        ->addDecorator(new OverrideGutenbergDecorator($block));

    // Retourne le HTML final généré par le composant image
    return $imageCompoundComponent->getMarkup();
}
