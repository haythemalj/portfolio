/*
 * Darna Guest House demo helpers. Nothing here sends data anywhere:
 * - the booking bar opens the contact page with the chosen dates filled in;
 * - the contact page turns those details into a ready-to-send message;
 * - the newsletter form confirms on screen only.
 */
(function () {
  'use strict';

  document.querySelectorAll('[data-year]').forEach(function (el) {
    el.textContent = new Date().getFullYear();
  });

  // Newsletter (all pages)
  document.querySelectorAll('[data-demo-newsletter]').forEach(function (form) {
    var info = form.querySelector('.info');
    form.addEventListener('submit', function (event) {
      event.preventDefault();
      var input = form.querySelector('input[type="email"]');
      if (!input.checkValidity()) {
        info.textContent = 'Please enter a valid email address.';
        input.focus();
        return;
      }
      info.textContent = 'Thank you! This is a demo, so your email was not saved.';
      form.reset();
    });
  });

  // Booking bar: block a departure date before the arrival date.
  document.querySelectorAll('form.boking_table').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      var toDate = function (v) {
        var p = (v || '').split('/');
        return p.length === 3 ? new Date(+p[2], +p[1] - 1, +p[0]) : null;
      };
      var arrival = form.querySelector('[name="arrival"]'), departure = form.querySelector('[name="departure"]');
      var a = toDate(arrival.value), d = toDate(departure.value);
      if (a && d && d <= a) {
        event.preventDefault();
        departure.value = '';
        departure.setAttribute('placeholder', 'Pick a date after arrival');
        departure.focus();
      }
    });
  });

  // Contact page: prefill from the booking bar or a room's "Book now" button.
  var contact = document.getElementById('contactForm');
  if (contact) {
    var q = new URLSearchParams(window.location.search);
    var room = q.get('room'), arrival = q.get('arrival'), departure = q.get('departure');
    var adults = q.get('adults'), children = q.get('children');
    if (room || arrival || departure) {
      var field = function (name) { return contact.querySelector('[name="' + name + '"]'); };
      field('subject').value = 'Booking request' + (room ? ': ' + room : '');
      var lines = [];
      if (arrival) lines.push('Arrival: ' + arrival);
      if (departure) lines.push('Departure: ' + departure);
      if (adults) lines.push('Adults: ' + adults);
      if (children && children !== '0') lines.push('Children: ' + children);
      if (room) lines.push('Room: ' + room);
      field('message').value = (lines.length ? lines.join('\n') + '\n\n' : '') + 'Hello, I would like to check availability for these dates.';
      field('name').focus();
    }
  }
})();
