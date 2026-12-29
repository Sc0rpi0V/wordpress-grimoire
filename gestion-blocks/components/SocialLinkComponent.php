<?php

namespace Sc0rpi0V\Components;

class SocialLinkComponent extends TokenComponent
{
    /**
     * @var string $href URL du lien vers le réseau social.
     */
    private string $href = '';

    /**
     * @var string $service Nom du service ou du réseau social (ex. 'facebook', 'linkedin', 'youtube').
     */
    private string $service = '';

    /**
     * Définit l'URL du lien.
     *
     * @param string $href
     */
    public function setHref(string $href): void
    {
        $this->href = $href;
    }

    /**
     * Retourne l'URL du lien.
     *
     * @return string
     */
    public function getHref(): string
    {
        return $this->href;
    }

    /**
     * Définit le service ou réseau social.
     *
     * @param string $service
     */
    public function setService(string $service): void
    {
        $this->service = $service;
    }

    /**
     * Retourne le service ou réseau social.
     *
     * @return string
     */
    public function getService(): string
    {
        return $this->service;
    }

    /**
     * Génère le balisage HTML pour le lien social.
     *
     * @return string Le HTML généré.
     */
    public function getMarkup(): string
    {
        $this->clearChildren();

        $this->setTagName('li');
        $this->addClass('wp-social-link');

        // Préparation du composant selon le service spécifié
        switch ($this->getService()) {
            case 'facebook':
                $this->prepareFacebookComponent();
                break;
            case 'linkedin':
                $this->prepareLinkedinComponent();
                break;
            case 'youtube':
                $this->prepareYoutubeComponent();
                break;
        }

        return parent::getMarkup();
    }

    /**
     * Prépare le composant pour le lien Facebook.
     */
    private function prepareFacebookComponent(): void
    {
        $linkComponent = new LinkComponent();
        $linkComponent->addClass('wp-social-link-facebook');
        $linkComponent->addClass('bg-transparent');
        $linkComponent->setHref($this->getHref());

        $facebookIconComponent = new IconComponent('facebook');
        $linkComponent->addChild($facebookIconComponent->getMarkup());

        $this->addChild($linkComponent->getMarkup());
    }

    /**
     * Prépare le composant pour le lien LinkedIn.
     */
    private function prepareLinkedinComponent(): void
    {
        $this->addClass('wp-social-link-linkedin');

        $linkComponent = new LinkComponent();
        $linkComponent->addClass('wp-social-link-linkedin');
        $linkComponent->addClass('bg-transparent');
        $linkComponent->setHref($this->getHref());

        $linkedinIconComponent = new IconComponent('linkedin');
        $linkComponent->addChild($linkedinIconComponent->getMarkup());

        $this->addChild($linkComponent->getMarkup());
    }

    /**
     * Prépare le composant pour le lien YouTube.
     */
    private function prepareYoutubeComponent(): void
    {
        $this->addClass('wp-social-link-youtube');

        $linkComponent = new LinkComponent();
        $linkComponent->addClass('wp-social-link-youtube');
        $linkComponent->addClass('bg-transparent');
        $linkComponent->setHref($this->getHref());

        $youtubeIconComponent = new IconComponent('youtube');
        $linkComponent->addChild($youtubeIconComponent->getMarkup());

        $this->addChild($linkComponent->getMarkup());
    }
}
