<?php

namespace Sc0rpi0V\Components;

use Sc0rpi0V\Decorators\StyleDecorator;

class TokenComponent
{
    use HasClasses;
    use HasAttributes;
    use HasChildren;
    use HasCustomStyles;

    /**
     * @var string $tagName Le nom de la balise HTML utilisée pour le composant (par défaut 'div').
     */
    private string $tagName = 'div';

    /**
     * @var StyleDecorator[] $decorators Liste des décorateurs de style appliqués au composant.
     */
    private array $decorators = [];

    /**
     * Ajoute un décorateur de style à la liste des décorateurs.
     *
     * @param StyleDecorator $decorator
     */
    public function addDecorator(StyleDecorator $decorator): void
    {
        $this->decorators[] = $decorator;
    }

    /**
     * Applique tous les décorateurs au composant.
     */
    public function applyDecorators(): void
    {
        foreach ($this->decorators as $decorator) {
            $this->addClass($decorator->getClassName());
        }
    }

    /**
     * Retourne le nom de la balise HTML utilisée par le composant.
     *
     * @return string
     */
    public function getTagName(): string
    {
        return $this->tagName;
    }

    /**
     * Définit le nom de la balise HTML utilisée par le composant.
     *
     * @param string $tagName
     * @return static
     */
    public function setTagName(string $tagName): static
    {
        $this->tagName = $tagName;

        return $this;
    }

    /**
     * Génère le balisage HTML du composant.
     *
     * @return string Le HTML généré.
     */
    public function getMarkup(): string
    {
        $attributes = $this->prepareAttributes();
        $tagName = $this->getTagName();

        $markup = '<' . $tagName . ' ' . $attributes . '>';
        $markup .= join(' ', $this->getChildren());
        $markup .= '</' . $tagName . '>';

        return $markup;
    }

    /**
     * Prépare les attributs HTML à inclure dans la balise.
     *
     * @return string Une chaîne formatée contenant les attributs.
     */
    public function prepareAttributes(): string
    {
        $this->applyDecorators();

        $classes = $this->getClasses();

        if (count($classes) > 0) {
            $this->addAttribute('class', join(' ', $classes));
        }

        $attributes = '';
        foreach ($this->getAttributes() as $attribute => $value) {
            $attributes .=
                $this->escapeAttribute($attribute) .
                '="' .
                $this->escapeAttribute($value) .
                '" ';
        }

        return $attributes;
    }

    /**
     * Protège les valeurs des attributs HTML en échappant les caractères spéciaux.
     *
     * @param string $value La valeur à échapper.
     * @return string La valeur échappée.
     */
    public function escapeAttribute(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
