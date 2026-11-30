<?php
/**
 * First-visit disclaimer modal (Bar Council of India Rule 36 context).
 * Rendered hidden; main.js reveals it unless a valid acknowledgement is
 * stored in localStorage. Without JavaScript the site remains usable and the
 * full disclaimer is available at /disclaimer.
 */

defined('APP_ROOT') || exit('No direct access.');
?>
<div class="disclaimer" id="disclaimer-modal" data-disclaimer hidden>
    <div class="disclaimer__backdrop" aria-hidden="true"></div>
    <div class="disclaimer__dialog" role="dialog" aria-modal="true" aria-labelledby="disclaimer-title" aria-describedby="disclaimer-body" tabindex="-1">
        <p class="eyebrow">Before you proceed</p>
        <h2 class="disclaimer__title" id="disclaimer-title">Disclaimer</h2>
        <div class="disclaimer__body" id="disclaimer-body">
            <p>The Bar Council of India does not permit advocates to solicit work or advertise. By clicking <strong>“I Acknowledge”</strong>, you confirm that:</p>
            <ol>
                <li>You are accessing this website voluntarily, of your own accord, to seek information about Adv. Jwalin J. Desai and the legal practice.</li>
                <li>This website is intended for general information only and is not intended to solicit or invite professional work in any manner.</li>
                <li>There has been no advertisement, personal communication, solicitation, invitation or inducement of any kind from the advocate or anyone on the advocate’s behalf.</li>
                <li>The content of this website does not constitute legal advice and should not be relied upon as such.</li>
                <li>Accessing or using this website, or contacting the advocate through it, does not create an advocate–client relationship.</li>
            </ol>
        </div>
        <div class="disclaimer__actions">
            <button type="button" class="btn btn--primary" data-disclaimer-accept>I Acknowledge</button>
            <button type="button" class="btn btn--ghost" data-disclaimer-decline>Decline &amp; Leave</button>
        </div>
        <p class="disclaimer__more"><a href="<?= e(url('disclaimer')) ?>">Read the full Website Disclaimer</a></p>
    </div>
</div>
