<?php

use Sc0rpi0V\Components\InnerHtml; // Composant pour manipuler le contenu HTML interne.
use Sc0rpi0V\Components\LinkComponent; // Composant pour gérer les liens (dans ce cas, pour le bouton "lire la suite").
use Sc0rpi0V\Decorators\ButtonBehaviourDecorator; // Décorateur pour appliquer des comportements spécifiques au bouton.
use Sc0rpi0V\Decorators\ButtonThemeDecorator; // Décorateur pour appliquer un thème au bouton.
use Sc0rpi0V\Decorators\IsStyleOutlineDecorator; // Décorateur pour appliquer un style de bouton avec une bordure.
use Sc0rpi0V\Decorators\TextAlignDecorator; // Décorateur pour aligner le texte du bouton.
use Sc0rpi0V\Decorators\ButtonWidthDecorator; // Décorateur pour définir la largeur du bouton.
use Sc0rpi0V\Decorators\IsStyleLinkDecorator; // Décorateur pour appliquer un style de lien au bouton.
use Sc0rpi0V\Decorators\TextColorDecorator; // Décorateur pour appliquer une couleur de texte.
use Sc0rpi0V\Decorators\ExcerptButtonDecorator; // Décorateur spécifique pour personnaliser l'apparence du bouton "excerpt".
use Sc0rpi0V\Components\IconComponent; // Composant pour ajouter une icône (utilisé ici pour ajouter une flèche).
use Sc0rpi0V\Components\TokenComponent; // Composant principal pour gérer le bloc d'extrait de contenu.
use Sc0rpi0V\Components\ParagraphComponent; // Composant pour gérer les paragraphes dans l'extrait de contenu.
use Sc0rpi0V\Decorators\OverrideGutenbergDecorator; // Décorateur pour remplacer les styles par défaut de Gutenberg par des styles personnalisés.

add_action('render_block_core/post-excerpt', 'domain_excerpt_render', 11, 3);
// Action qui est déclenchée lors du rendu du bloc "post-excerpt", appelant la fonction "domain_excerpt_render".

function domain_excerpt_render(string $blockContent, array $block): string
{
    // Crée une instance du composant principal pour gérer le bloc d'extrait de contenu.
    $component = new TokenComponent();
    // Crée une instance du composant InnerHtml pour manipuler le contenu HTML du bloc.
    $innerHtml = new InnerHtml();

    // Récupère le contenu HTML brut du bloc.
    $content = $innerHtml->getInnerHtml($blockContent);
    // Extrait tous les éléments du contenu HTML.
    $elements = $innerHtml->getElements($content);

    // Ajoute la classe CSS "wp-block-post-excerpt" au composant principal.
    $component->addClass('wp-block-post-excerpt');

    // Définit la longueur de l'extrait.
    $length = 0;
    // Récupère l'extrait du post courant.
    $excerpt = get_the_excerpt();
    if (!empty($block['attrs']['excerptLength'])) {
        // Si une longueur d'extrait est spécifiée, on la prend en compte.
        $length = $block['attrs']['excerptLength'];
        // Tronque l'extrait à la longueur spécifiée.
        $excerpt = wp_trim_words($excerpt, $length);
    }

    // Crée un composant de paragraphe pour envelopper l'extrait.
    $paragraphComponent = new ParagraphComponent();

    // Si le post est une page singulière (non un témoignage), on applique une classe pour italique.
    if (is_singular() && get_post_type() !== 'domain-cpt') {
        $paragraphComponent->addClass('italic');
    }

    // Ajoute l'extrait comme enfant du paragraphe.
    $paragraphComponent->addChild($excerpt);
    // Ajoute le paragraphe comme enfant du composant principal.
    $component->addChild($paragraphComponent->getMarkup());

    // Parcours tous les éléments extraits pour traiter les liens.
    foreach ($elements as $element) {
        // Si l'élément contient la classe 'wp-block-post-excerpt__more-text', c'est le bouton "lire la suite".
        if (str_contains($element->getAttribute('class'), 'wp-block-post-excerpt__more-text')) {
            // Récupère l'élément <a> (lien) dans le contenu du bloc.
            $linkElement = $innerHtml->getElement($blockContent, 'a');

            if ($linkElement) {
                // Récupère l'URL du lien et son texte.
                $link = $linkElement->getAttribute('href');
                $linkText = $linkElement->textContent;

                // Crée un bouton avec le lien et le texte.
                $excerptButton = new LinkComponent();
                $excerptButton->setHref($link);
                $excerptButton->addChild($linkText);

                // Si le post est un témoignage, personnalise le bouton pour les témoignages.
                if (get_post_type() === 'domain-cpt') {
                    $excerptButton = domain_excerpt_render_cpt($excerptButton);
                }

                // Si le post est un article standard, personnalise le bouton pour les articles.
                if (get_post_type() === 'post') {
                    $excerptButton = domain_excerpt_render_post($excerptButton);
                }

                // Ajoute le bouton comme enfant du composant principal.
                $component->addChild($excerptButton->getMarkup());
            }
        }
    }

    // Applique un décorateur pour remplacer les styles de Gutenberg.
    $component->addDecorator(new OverrideGutenbergDecorator($block));

    // Retourne le rendu final du composant avec l'extrait et les boutons.
    return $component->getMarkup();
}

function domain_excerpt_render_cpt(LinkComponent $excerptButton): LinkComponent
{
    // Personnalise le bouton pour les témoignages.
    $excerptButton->addDecorator(new ButtonThemeDecorator()); // Applique un thème de bouton.
    $excerptButton->addDecorator(new ButtonBehaviourDecorator()); // Applique un comportement spécifique au bouton.
    $excerptButton->addDecorator(new ButtonWidthDecorator(100)); // Définit la largeur du bouton à 100%.
    $excerptButton->addDecorator(new IsStyleOutlineDecorator('light')); // Applique un style de bouton avec une bordure claire.
    $excerptButton->addDecorator(new TextAlignDecorator('center')); // Centre le texte dans le bouton.

    return $excerptButton;
}

function domain_excerpt_render_post(LinkComponent $excerptButton): LinkComponent
{
    // Personnalise le bouton pour les articles standards.
    $excerptButton->addDecorator(new ButtonThemeDecorator()); // Applique un thème de bouton.
    $excerptButton->addDecorator(new ButtonBehaviourDecorator()); // Applique un comportement spécifique au bouton.
    $excerptButton->addDecorator(new IsStyleLinkDecorator('tonic')); // Applique un style de lien au bouton.
    $excerptButton->addDecorator(new ExcerptButtonDecorator()); // Applique un décorateur spécifique au bouton d'extrait.

    // Crée une icône (flèche droite) à ajouter au bouton.
    $iconArrowRight = new IconComponent('arrow_right');
    // Ajoute l'icône au bouton.
    $excerptButton->addChild($iconArrowRight->getMarkup());

    return $excerptButton;
}
