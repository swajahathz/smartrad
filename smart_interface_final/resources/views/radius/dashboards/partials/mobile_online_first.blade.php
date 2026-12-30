{{-- Mobile only: show the "Online Subs" card first. Desktop layout is untouched.
     To revert: delete this file, its @include, and the dash-side / dash-online classes. --}}
<style>
@media (max-width: 991.98px) {
  .dash-side,
  .dash-side > .row,
  .dash-side > .row > div,
  .dash-side > .row > div > .row { display: contents; }
  .dash-online { order: -1; }
}
</style>
