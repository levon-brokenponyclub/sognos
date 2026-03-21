/**
 * Theme scripts for the Sognos child theme.
 *
 * Modular architecture - loads scripts from /js folder
 */

/* ========================
  CONSOLE INTRO
======================== */

function sognos_console_intro() {
  console.log(
    "%c       \n  B    \n  P C  \n       ",
    "background: #333; color: #eee; font-weight: bold",
  );

  console.log(
    "%c Hello there curious one. \n If you're interested in how we do what we do \n why not send a mail to hello@brokenpony.club",
    "background: #333; color: #eee;",
  );
}
