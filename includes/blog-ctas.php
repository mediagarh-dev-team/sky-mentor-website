<?php
/**
 * Call-to-action banners placed inside blog articles.
 *
 * blog/post.php inserts each banner directly BEFORE the first H2/H3 whose text
 * starts with 'before' (not case-sensitive). The post itself is never edited,
 * so a banner can be moved or removed here without touching the article in
 * the admin panel.
 *
 * Keyed by post slug. 'cta' picks one of the designs in blog_cta_html():
 *   demo, fees, institutes, callback, egca, eligibility, cadet, medical, career
 *
 * A heading that is renamed in the admin panel simply stops matching, and
 * that banner is skipped rather than breaking the page.
 */

return [
    'best-pilot-training-institutes-in-india' => [
        ['before' => '2. Avyanna Aviation',                     'cta' => 'demo'],
        ['before' => 'Airline Cadet Pilot Programmes',          'cta' => 'fees'],
        ['before' => 'Conclusion',                              'cta' => 'institutes'],
    ],

    'egca-login-and-registration-guide' => [
        ['before' => 'Common eGCA Login and Registration Issues', 'cta' => 'egca'],
        ['before' => 'Why Choose Sky Mentors',                    'cta' => 'demo'],
        ['before' => 'Conclusion',                                'cta' => 'callback'],
    ],

    'how-to-become-a-pilot-in-india' => [
        ['before' => 'Step 5 and 6',                            'cta' => 'eligibility'],
        ['before' => 'Where to start',                          'cta' => 'demo'],
    ],

    'dgca-ground-classes-what-to-expect' => [
        ['before' => 'Where to start',                          'cta' => 'demo'],
    ],

    'pilot-training-cost-in-india' => [
        ['before' => 'Where to start',                          'cta' => 'fees'],
    ],

    'cadet-pilot-program-selection-guide' => [
        ['before' => 'Where to start',                          'cta' => 'cadet'],
    ],

    'dgca-class-1-and-class-2-medical' => [
        ['before' => 'Where to start',                          'cta' => 'medical'],
    ],

    'pilot-career-vs-other-professions' => [
        ['before' => 'Where to start',                          'cta' => 'career'],
    ],
];
