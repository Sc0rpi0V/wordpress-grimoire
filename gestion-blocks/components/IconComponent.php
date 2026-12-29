<?php

namespace Sc0rpi0V\Components;

use Exception;
use Sc0rpi0V\Components\Icons\ArrowBottomIcon;
use Sc0rpi0V\Components\Icons\ArrowLeftIcon;
use Sc0rpi0V\Components\Icons\ArrowRightIcon;
use Sc0rpi0V\Components\Icons\FacebookIcon;
use Sc0rpi0V\Components\Icons\LinkedinIcon;
use Sc0rpi0V\Components\Icons\YoutubeIcon;
use Sc0rpi0V\Components\Icons\BurgerMenuIcon;
use Sc0rpi0V\Components\Icons\CloseIcon;
use Sc0rpi0V\Components\Icons\ArrowBottomDetailsIcon;
use Sc0rpi0V\Components\Icons\MonogramDomainIcon;

class IconComponent extends TokenComponent
{
    // Propriété privée pour stocker le nom de l'icône à utiliser
    private string $icon = '';

    /**
     * Constructeur de la classe IconComponent.
     * 
     * Ce constructeur initialise l'icône en fonction de la chaîne passée en paramètre.
     *
     * @param string $icon Le nom de l'icône à afficher (par exemple, 'facebook', 'youtube', etc.).
     */
    public function __construct(string $icon)
    {
        $this->icon = $icon;
    }

    /**
     * Méthode pour obtenir le nom de l'icône.
     * 
     * @return string Le nom de l'icône.
     */
    public function getIcon(): string
    {
        return $this->icon;
    }

    /**
     * Méthode pour générer le code HTML de l'icône.
     * 
     * Cette méthode vérifie d'abord si l'icône demandée existe parmi les icônes prédéfinies.
     * Si l'icône est trouvée, elle crée l'instance correspondante, y ajoute les classes et attributs
     * nécessaires, puis retourne le code HTML généré.
     * 
     * Si l'icône n'est pas trouvée, une exception est levée.
     * 
     * @return string Le code HTML de l'icône.
     * @throws Exception Si l'icône demandée n'existe pas dans les icônes prédéfinies.
     */
    public function getMarkup(): string
    {
        // Tableau associatif des icônes disponibles et de leurs classes associées
        $iconComponents = [
            'arrow_bottom' => ArrowBottomIcon::class,
            'arrow_right' => ArrowRightIcon::class,
            'arrow_left' => ArrowLeftIcon::class,
            'facebook' => FacebookIcon::class,
            'linkedin' => LinkedinIcon::class,
            'youtube' => YoutubeIcon::class,
            'burger_menu' => BurgerMenuIcon::class,
            'close' => CloseIcon::class,
            'arrow_bottom_details' => ArrowBottomDetailsIcon::class,
            'monogram_domain' => MonogramDomainIcon::class,
        ];

        // Vérifie si l'icône demandée existe dans le tableau
        if (!array_key_exists($this->getIcon(), $iconComponents)) {
            throw new Exception(
                sprintf(
                    'The icon %s does not exist in IconComponent. If you want to use a new icon, please add this icon in <code>IconComponent</code>',
                    $this->getIcon()
                )
            );
        }

        // Obtient la classe correspondante à l'icône
        $iconClassName = $iconComponents[$this->getIcon()];

        // Crée une instance de l'icône
        $iconComponent = new $iconClassName();

        // Ajoute les classes de l'instance de la classe parente (si elles existent)
        foreach ($this->getClasses() as $class) {
            $iconComponent->addClass($class);
        }

        // Ajoute les attributs de l'instance de la classe parente (si ils existent)
        foreach ($this->getAttributes() as $attribute => $value) {
            $iconComponent->addAttribute($attribute, $value);
        }

        // Retourne le code HTML généré pour l'icône
        return $iconComponent->getMarkup();
    }
}
