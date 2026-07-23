<?php

use Beebmx\KirbyBlade\Application;
use Beebmx\KirbyBlade\Blade;
use Beebmx\KirbyBlade\Facades\Blade as BladeFacade;
use Beebmx\KirbyBlade\Template;
use Illuminate\Container\Container;
use Kirby\Cms\App as Kirby;

/**
 * AVTMX site helpers.
 */
Kirby::plugin('avtmx/site', [
    'hooks' => [
        /**
         * Register the templates directory as an anonymous component path so
         * `<x-secciones.hero />`, `<x-layout>`, … resolve to their Blade files.
         * kirby-blade only auto-registers plugin component paths, not the
         * project's own templates root.
         */
        'system.loadPlugins:after' => function () {
            if (! Kirby::instance()->option('beebmx.kirby-blade.bootstrap', false)) {
                return;
            }

            $container = Application::getInstance();
            Container::setInstance($container);

            // Idempotent: the Blade constructor only sets up the container once.
            new Blade(
                Template::getPathTemplates(),
                Template::getPathViews(),
                $container
            );

            BladeFacade::anonymousComponentPath(Template::getPathTemplates());
        },
    ],
    'siteMethods' => [
        /**
         * Builds a wa.me link from the configured WhatsApp number.
         * Strips everything that is not a digit.
         */
        'whatsappUrl' => function (?string $text = null): ?string {
            $number = preg_replace('/\D/', '', (string) $this->whatsapp()->value());

            if ($number === '') {
                return null;
            }

            $url = 'https://wa.me/' . $number;

            if ($text) {
                $url .= '?text=' . rawurlencode($text);
            }

            return $url;
        },
    ],
    'fileMethods' => [
        /**
         * WebP URL for an image, optionally capped to a max width. SVGs and
         * non-image files are returned untouched (they can't be rasterized).
         * The global thumbs `format` (webp) does the actual conversion.
         */
        'webp' => function (?int $width = null): string {
            if ($this->type() !== 'image' || $this->extension() === 'svg') {
                return $this->url();
            }

            $width = $width ? min($width, $this->width()) : $this->width();

            return $this->resize($width)->url();
        },
    ],
    'pageMethods' => [
        /**
         * Experiences to feature on the home page. Uses the manually
         * selected + ordered list from the `experiencias` field when
         * present, otherwise falls back to every listed experience.
         */
        'homeExperiencias' => function () {
            $selected = $this->experiencias()->toPages();

            if ($selected->isNotEmpty()) {
                return $selected;
            }

            return page('experiencias')?->children()->listed() ?? new \Kirby\Cms\Pages;
        },
    ],
]);
