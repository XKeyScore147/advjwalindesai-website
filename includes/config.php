<?php
/**
 * Site configuration — Adv. Jwalin J. Desai
 *
 * All site-wide details live here. Edit values in this file to update the
 * website; no database is used. Practice areas, sectors and office details
 * live in /data.
 */

defined('APP_ROOT') || exit('No direct access.');

return [
    // ------------------------------------------------------------------
    // Identity
    // ------------------------------------------------------------------
    'site_name'    => 'Jwalin J. Desai',
    'advocate'     => [
        'name'        => 'Jwalin J. Desai',
        'display'     => 'Adv. Jwalin J. Desai',
        'designation' => 'Advocate & Legal Advisor',
        // Path (relative to /assets/images/) of a verified professional
        // photograph. Leave null until a photograph is supplied by the owner.
        'portrait'    => null,
        // Verified credentials only. Leave empty arrays until the owner
        // supplies and confirms each item (see README → Missing information).
        'qualifications' => [],      // e.g. ['B.A. LL.B. — University name, Year']
        'enrolment'      => null,    // e.g. 'Bar Council of Gujarat — Enrolment No. G/xxxx/yyyy'
        'memberships'    => [],      // e.g. ['Gujarat High Court Advocates Association']
        'courts'         => [],      // e.g. ['High Court of Gujarat', 'City Civil Court, Ahmedabad']
    ],

    // ------------------------------------------------------------------
    // Branding
    // ------------------------------------------------------------------
    'brand' => [
        'wordmark_line1' => 'Jwalin J. Desai',
        'wordmark_line2' => 'Advocate & Legal Advisor',
        // The previous website used an infinity-shaped mark (kept at
        // assets/images/branding/logo-mark-original.png). Its provenance is
        // unconfirmed, so the typographic wordmark is shown by default.
        // Set to a path relative to /assets/images/ to display a verified logo.
        'logo_image'     => null,
    ],

    // ------------------------------------------------------------------
    // URLs & SEO
    // ------------------------------------------------------------------
    // Canonical origin used for canonical tags, Open Graph and the sitemap.
    'site_url'      => 'https://advjwalindesai.com',
    'default_title' => 'Adv. Jwalin J. Desai — Advocate & Legal Advisor, Ahmedabad',
    'default_description' => 'Adv. Jwalin J. Desai is an advocate and legal advisor in Ahmedabad, Gujarat, with a multidisciplinary practice across corporate, commercial, regulatory, technology and individual legal matters.',
    'og_image'      => 'assets/images/branding/og-image.jpg',
    'locale'        => 'en_IN',

    // ------------------------------------------------------------------
    // Disclaimer modal
    // ------------------------------------------------------------------
    'disclaimer' => [
        'enabled'          => true,
        // Number of days an acknowledgement is remembered in the browser.
        'remember_days'    => 30,
        // Where a visitor is sent if they choose not to proceed.
        'decline_url'      => 'https://www.google.com/',
        // Bump this value after materially changing the disclaimer text so
        // that returning visitors are asked to acknowledge it again.
        'version'          => '2026-11',
    ],

    // ------------------------------------------------------------------
    // Misc
    // ------------------------------------------------------------------
    'year_established' => null, // Not published until verified.
    'timezone'         => 'Asia/Kolkata',
    'asset_version'    => '1.0.0', // Bump to bust browser caches after JS edits.
    // When assets/css/site.min.css is up to date, inline it into each page
    // (fewer render-blocking requests). Set to false to link it instead.
    'inline_css'       => true,
];
