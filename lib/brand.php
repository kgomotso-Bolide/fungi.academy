<?php
/* Everything that makes this installation Fungi rather than SPS, Equinix or Maziv.
 *
 * THIS IS THE ONLY PER-SITE PHP FILE. Every other .php file in this repository
 * is shared verbatim with the other three academies and is written here by
 * tools/sync-backend.php in the SPS repository, which overwrites without
 * asking. It refuses to touch this one.
 *
 * So: if you find yourself wanting to edit a page because "Fungi says X and SPS
 * says Y", the answer is a new key in here and brand('key') in the page — added
 * to SPS and synced back out. If you edit the page here instead, the next sync
 * silently reverts you.
 *
 * Nothing secret belongs here — this file is deployed into the web root along
 * with everything else. Credentials live in ~/private/fungiacademy-config.php.
 */

return [

  /* The academy, and the company whose academy it is.
     TO CONFIRM: the site currently uses two different names for the company.
     contact.html's footer said "Fungi Utilities (Pty) Ltd" and pm-progress.html's
     said "Fungi — Digital Utility" — two different entities claiming copyright
     on two pages of one site, which is what happens when a paragraph is copied
     and half-edited. The registered name is used below because a copyright line
     and a privacy notice both need the entity, not the tagline. If the registered
     name is something else, this is the one line to change. */
  'academy'       => 'Fungi Academy',
  'company'       => 'Fungi Utilities (Pty) Ltd',

  /* Used mid-sentence — "for Fungi employees", "Fully funded by Fungi". */
  'company_short' => 'Fungi',

  /* Relative to the site root. Fungi's logo lives in images/; SPS's is at the
     top level. Both are correct — do not "tidy" either to match the other, as
     the file is referenced from the static .html pages this application never
     touches, and moving it breaks those. */
  'logo'          => 'images/Fungi-logos-03.webp',
  'logo_alt'      => 'Fungi — Digital Utility',

  /* Registrations and reset notifications. Centenary runs the academy for all
     four companies, so this is Centenary's address, not Fungi's. */
  'academy_email'   => 'kgomotso@centenarynetworks.com',

  /* Fungi publishes a company-side address as well; SPS does not, and leaves
     this empty so the line is omitted rather than rendered blank. */
  'enquiries_email' => 'info@fungienergy.co.za',

  /* Kgomotso's cellphone, on her instruction of 29 Oct 2026: she takes the
     academy's calls herself. The same number is on every academy. */
  /* The Graduates page is called Alumni here (3 Nov 2026). Nav and footer
     only; the address stays /graduates. */
  'graduates_label' => 'Alumni',

  'phone'         => '+27 81 015 5135',
  'phone_href'    => '+27810155135',
  'office_hours'  => 'Monday–Friday, 08:00–17:00 SAST',

  /* Placeholder text in the registration form. Each company numbers its staff
     and names its teams differently, and a form suggesting another company's
     conventions looks like it was not written for you. */
  'empno_example' => 'e.g. FU1234',
  'dept_example'  => 'e.g. Metering, Billing, Field Ops',

  /* Centenary Networks' accreditation, not Fungi's. Identical on all four sites
     because it is one accreditation held by one provider. */
  'accred_no'     => '07-QCTO/SDP180526182035',
  'accred_valid'  => '15 May 2026 – 14 May 2031',

  /* Bumped on any release that changes styles.css or a .js file.
     See asset() in lib/chrome.php for why this is not optional. */
  'asset_version' => '20261208b',

  /* Self sign-up (11 Nov 2026, as on SPS since 10 Nov): a person creates their
     own account on signup.php and puts themselves on a course, with no HR step.
     Accounts appear in Admin > Users and can be disabled there. Also switches
     on the study-only learner nav and drops the Profile link. */
  'self_signup' => '1',
  /* Graduates page taken off, 11 Nov 2026 (nav, footer and the page). */
  'hide_graduates' => '1',

  /* The signed-in app frame (16 Nov 2026, Sibusiso): a left sidebar and top
     bar for learners (Home, Skills, My files, Account) and for staff (the
     admin links, grouped), in place of the top nav on the signed-in pages.
     The public site is unchanged. See chrome_app_shell() in lib/chrome.php. */
  'app_shell' => '1',

  /* The study tutor (16 Nov 2026, Kgomotso): answers from the course material,
     static until a model is connected. Sidebar item, a Home card, and an
     "Ask your tutor" panel on module pages. See lib/tutor.php. */
  'tutor' => '1',
  /* The paid AI Tutor tab (8 Dec 2026, Sibusiso): Claude writes the answers, for
     learners an admin switches on (Administration > AI Tutor). '1' = per learner,
     'all' = every learner (the company pays). See lib/tutor_claude.php. */
  'ai_tutor' => '1',
  /* 9 Dec 2026, as on SPS: the Careers page (careers.html) in the top menu, the job seekers' CV form
     (careers-apply.php) and Administration > Careers. Needs /setup (table job_applications). */
  'careers' => '1',
  'nav_extra' => ['careers' => 'Careers'],
  /* The guided tour of the signed-in area (18 Nov 2026, synced from SPS): Skip tour / Back / Next,
     once on first arrival, replayed from "Take the tour". See tour.js. */
  'tour' => '1',
];
