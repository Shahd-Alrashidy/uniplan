/* ================================================================
   UNIPLAN — shared front-end JavaScript
   ================================================================
   Linked from every authenticated page via the shared
   layouts/uniplan.blade.php layout.

   HISTORY NOTE: this file used to have placeholder functions for
   the AI Summarizer and Study Session forms that called
   event.preventDefault() on submit, intended as stubs for future
   phases. That turned out to be a real bug once those forms were
   actually built in Laravel (Phase 5/7) - the placeholders
   silently blocked real form submissions from ever reaching the
   server. They've been removed. Each page that needs JS behavior
   scoped to JUST that page (like the AI Summarizer's loading
   state) uses a small inline <script> block instead, which can't
   accidentally collide with a same-named element on another page.
   ================================================================ */

document.addEventListener("DOMContentLoaded", function () {
  initMobileNav();
  initDoubleSubmitGuard();
});

/* ----------------------------------------------------------------
   Mobile nav toggle (Phase 9)
   The sidebar is a fixed-position overlay below 980px width (see
   style.css) instead of a permanent column. This just toggles the
   "open" class that slides it into view, and closes it again on
   backdrop click or when a nav link is tapped (so navigating
   somewhere new doesn't leave the menu stuck open).
---------------------------------------------------------------- */
function initMobileNav() {
  const toggle = document.getElementById("mobileNavToggle");
  const sidebar = document.getElementById("sidebar");
  const backdrop = document.getElementById("mobileNavBackdrop");

  // Guard clause - these elements only exist on authenticated pages
  // using layouts/uniplan.blade.php, not the public landing page.
  if (!toggle || !sidebar || !backdrop) return;

  function openNav() {
    sidebar.classList.add("open");
    backdrop.classList.add("open");
  }

  function closeNav() {
    sidebar.classList.remove("open");
    backdrop.classList.remove("open");
  }

  // BUG FIX: this used to only ever call openNav(), so clicking the
  // hamburger a second time (the natural way to close a menu) did
  // nothing. Now it checks whether the sidebar is already open and
  // does the opposite action.
  toggle.addEventListener("click", function () {
    if (sidebar.classList.contains("open")) {
      closeNav();
    } else {
      openNav();
    }
  });
  backdrop.addEventListener("click", closeNav);

  // Close the menu automatically after tapping any nav link -
  // otherwise it'd stay open covering the new page underneath it.
  sidebar.querySelectorAll(".nav-link").forEach(function (link) {
    link.addEventListener("click", closeNav);
  });
}

/* ----------------------------------------------------------------
   Prevent double-submit (Phase 9)
   Disables a form's submit button the moment it's submitted, so an
   impatient double-click (or a slow connection) can't fire the same
   POST twice and create a duplicate subject/task/session/note
   before the page has a chance to redirect away.

   Deliberately does NOT call preventDefault() - the form still
   submits normally. This is exactly the class of mistake that
   broke the Study Sessions form back in Phase 5/6, so this only
   ever disables the button, never blocks the submission itself.
---------------------------------------------------------------- */
function initDoubleSubmitGuard() {
  document.querySelectorAll("form").forEach(function (form) {
    // Skip delete forms (they all use @method('DELETE'), which Laravel
    // renders as a hidden _method=DELETE input). These use a confirm()
    // dialog via their onsubmit attribute - if the student clicks
    // Cancel, the confirm() stops the actual submission, but the
    // 'submit' event still reaches OUR listener too (preventDefault
    // doesn't stop other listeners from running). Without this check,
    // clicking Cancel would leave the button stuck disabled and
    // showing "Please wait…" even though nothing was submitted.
    const methodField = form.querySelector('input[name="_method"]');
    if (methodField && methodField.value === "DELETE") return;

    form.addEventListener("submit", function () {
      const button = form.querySelector('button[type="submit"]');
      if (!button || button.disabled) return;

      button.disabled = true;
      button.dataset.originalText = button.textContent;
      button.textContent = "Please wait…";
    });
  });
}
