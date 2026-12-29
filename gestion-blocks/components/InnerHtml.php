<?php

namespace Sc0rpi0V\Components;

use DOMDocument;
use DOMElement;

class InnerHtml
{
    /**
     * Prépare un objet DOMDocument à partir d'une chaîne HTML.
     * Enveloppe le contenu dans une structure HTML valide pour s'assurer qu'il peut être parsé.
     *
     * @param string $html Le HTML à parser.
     * @return DOMDocument L'objet DOMDocument préparé.
     */
    public function prepareDom(string $html): DOMDocument
    {
        $dom = new DOMDocument();
        libxml_use_internal_errors(true); // Ignorer les erreurs pour les HTML mal formés

        $wrappedHtml =
            '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>' .
            $html .
            '</body></html>'; // Envelopper le contenu pour une structure valide

        $dom->loadHTML($wrappedHtml, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        libxml_clear_errors(); // Nettoyer les erreurs éventuelles
        return $dom;
    }

    /**
     * Retourne un tableau des éléments DOM enfants du contenu HTML fourni.
     *
     * @param string $html Le HTML à analyser.
     * @return array Un tableau d'éléments DOM (DOMElement).
     */
    public function getElements(string $html): array
    {
        if (trim($html) === '') {
            return [];
        }

        $dom = $this->prepareDom($html);
        $body = $dom->getElementsByTagName('body')->item(0);

        $elements = [];

        foreach ($body->childNodes as $element) {
            if ($element instanceof DOMElement) {
                $elements[] = $element;
            }
        }

        return $elements;
    }

    /**
     * Retourne le premier élément DOM trouvé dans le HTML ou correspondant à un tag spécifique.
     *
     * @param string $html Le HTML à analyser.
     * @param string|null $tagName (Optionnel) Le nom du tag recherché.
     * @return DOMElement|null L'élément trouvé ou null si aucun élément ne correspond.
     */
    public function getElement(string $html, string $tagName = null): ?DOMElement
    {
        if (trim($html) === '') {
            return null;
        }

        $dom = $this->prepareDom($html);

        if ($tagName === null) {
            $bodyElement = $dom->getElementsByTagName('body')->item(0);
            foreach ($bodyElement->childNodes as $child) {
                if ($child instanceof DOMElement) {
                    return $child; // Retourne le premier élément enfant trouvé
                }
            }
        } else {
            $elements = $dom->getElementsByTagName($tagName);
            if ($elements->length > 0) {
                return $elements->item(0); // Retourne le premier élément du tag recherché
            }
        }

        return null;
    }

    /**
     * Retourne le HTML complet pour un élément DOM donné.
     *
     * @param DOMElement $element L'élément DOM à convertir.
     * @return string Le HTML complet de l'élément.
     */
    public function getHtmlFromElement(DOMElement $element): string
    {
        return $element->ownerDocument->saveHTML($element);
    }

    /**
     * Retourne le HTML interne d'un élément DOM donné.
     *
     * @param DOMElement $element L'élément DOM à analyser.
     * @return string Le contenu HTML interne de l'élément.
     */
    public function getInnerHtmlFromElement(DOMElement $element): string
    {
        $innerHtml = '';

        foreach ($element->childNodes as $child) {
            $innerHtml .= $element->ownerDocument->saveHTML($child); // Concatène les enfants en HTML
        }

        return $innerHtml;
    }

    /**
     * Retourne le HTML interne d'un bloc HTML.
     *
     * @param string $html Le HTML à analyser.
     * @return string Le contenu HTML interne.
     */
    public function getInnerHtml(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }

        $dom = $this->prepareDom($html);
        $body = $dom->getElementsByTagName('body')->item(0);

        $innerHtml = '';

        if ($body instanceof DOMElement) {
            foreach ($body->childNodes as $element) {
                if ($element instanceof DOMElement) {
                    foreach ($element->childNodes as $child) {
                        $innerHtml .= $dom->saveHTML($child);
                    }
                }
            }
        }

        return $innerHtml;
    }

    /**
     * Retourne le HTML interne du premier élément correspondant à un tag spécifique.
     *
     * @param string $html Le HTML à analyser.
     * @param string $tagName Le nom du tag recherché.
     * @return string Le contenu HTML interne du tag, ou une chaîne vide si non trouvé.
     */
    public function getInnerHtmlFromTagName(string $html, string $tagName): string
    {
        if (trim($html) === '') {
            return '';
        }

        $dom = $this->prepareDom($html);
        $elements = $dom->getElementsByTagName($tagName);

        if ($elements->length > 0) {
            return $this->getInnerHtmlFromElement($elements->item(0));
        }

        return '';
    }

    /**
     * Supprime l'intérieur du premier élément correspondant à un tag spécifique et retourne le HTML mis à jour.
     *
     * @param string $html Le HTML à analyser.
     * @param string $tagName Le nom du tag à vider.
     * @return string Le HTML mis à jour après suppression du contenu.
     */
    public function deleteInnerHtmlFromTagName(string $html, string $tagName): string
    {
        if (trim($html) === '') {
            return ''; // Retourner une chaîne vide si le HTML fourni est vide
        }

        $dom = $this->prepareDom($html);
        $elements = $dom->getElementsByTagName($tagName);

        if ($elements->length > 0) {
            $summary = $elements->item(0); // Récupère le premier élément <tagName>
            $summary->parentNode->removeChild($summary); // Supprime le noeud <tagName> du DOM
        }

        $body = $dom->getElementsByTagName('body')->item(0);

        $innerHtml = '';

        if ($body instanceof DOMElement) {
            foreach ($body->childNodes as $element) {
                if ($element instanceof DOMElement) {
                    foreach ($element->childNodes as $child) {
                        $innerHtml .= $dom->saveHTML($child);
                    }
                }
            }
        }

        return $innerHtml;
    }
}
