<?php
/**
 * PRO upsell content, generated from the plogins.com registry by
 * scripts/gen-pro-upsell.mjs. The admin upsell renders this; curate the
 * feature list to fit this plugin's settings screen (do not invent features).
 *
 * @package sojlo-pro
 */

defined('ABSPATH') || exit;

return [
    'name'       => 'Sojlo Pro',
    'url'        => 'https://plogins.com/sojlo-pro/pricing/',
    'sellable'   => true,
    'price_from' => 29,
    'currency'   => 'EUR',
    'lead'       => [
        'en' => 'All PRO features run on the free rules engine.',
        'pl' => 'Wszystkie funkcje PRO działają na darmowym silniku reguł.',
    ],
    'features'   => [
        [
            'en' => ['title' => 'Rules on the product editor', 'desc' => 'Set a product\'s min, max and step on its own Inventory tab instead of adding a product-scoped row to the rules table. The free plugin already supports per-product rules; this changes where you set them.'],
            'pl' => ['title' => 'Reguły w edytorze produktu', 'desc' => 'Ustawiasz min, max i krok w edytorze produktu, w zakładce Magazyn, zamiast dodawać regułę o zasięgu produktu w tabeli reguł. Darmowa wtyczka obsługuje już reguły dla pojedynczych produktów; to zmienia miejsce, w którym je ustawiasz.'],
        ],
        [
            'en' => ['title' => 'Per-role rules', 'desc' => 'Different quantity rules and minimum order totals for each of your site\'s roles and for guests, on WooCommerce > Sojlo Role Rules.'],
            'pl' => ['title' => 'Reguły dla ról', 'desc' => 'Różne reguły ilości i minimalna wartość zamówienia dla każdej roli użytkownika w sklepie i dla gości, na ekranie WooCommerce > Sojlo Role Rules.'],
        ],
        [
            'en' => ['title' => 'Scheduled rules', 'desc' => 'Activate or relax quantity rules and minimum order totals over a date range on WooCommerce > Sojlo Schedules.'],
            'pl' => ['title' => 'Reguły z harmonogramem', 'desc' => 'Włączaj lub łagodź reguły ilości i minimalną wartość zamówienia w zakresie dat na ekranie WooCommerce > Sojlo Schedules.'],
        ],
        [
            'en' => ['title' => 'Bulk import', 'desc' => 'Import per-product min, max and step overrides from CSV on WooCommerce > Sojlo Bulk Import.'],
            'pl' => ['title' => 'Import zbiorczy', 'desc' => 'Importuj z pliku CSV nadpisania min, max i kroku dla pojedynczych produktów na ekranie WooCommerce > Sojlo Bulk Import.'],
        ],
        [
            'en' => ['title' => 'Conditional rules', 'desc' => 'Apply rules only when the customer role, a product or category in the cart, a minimum subtotal or the shipping country matches, on WooCommerce > Sojlo Conditions.'],
            'pl' => ['title' => 'Reguły warunkowe', 'desc' => 'Stosuj reguły tylko wtedy, gdy pasuje rola klienta, produkt lub kategoria w koszyku, minimalna wartość koszyka albo kraj wysyłki. Ekran WooCommerce > Sojlo Conditions.'],
        ],
    ],
];
