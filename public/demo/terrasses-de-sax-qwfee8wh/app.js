// Prototype only: no data is sent anywhere.
const NL = {
  proto: "Gratis prototype — voorbeeldontwerp, niet officieel. Foto's, teksten en prijzen zijn voorbeelden.",
  navRooms: "Kamers", navPrices: "Prijzen", navMap: "Ligging", navReviews: "Reviews",
  phHero: "FOTO TE VERVANGEN — terras / gevel", phRoom: "FOTO TE VERVANGEN",
  heroEyebrow: "Gastenkamers · Dinant · Maasvallei",
  heroTitle: "Slapen in de straat van de saxofoon.",
  heroLead: "Een gastenhuis in de Rue Adolphe Sax, de straat van het Maison de Monsieur Sax, in het hart van Dinant.",
  ratingTxt: "· 28 Google-reviews", toCheck: "te controleren",
  ctaBook: "Reservering aanvragen", ctaRooms: "Bekijk de kamers",
  roomsEyebrow: "De kamers", roomsTitle: "Kies uw kamer",
  roomsNote: "Voorbeeld: aantal kamers, namen en voorzieningen nog te bevestigen met de eigenaar.",
  room1: "Kamer 1 (voorbeeld)", room2: "Kamer 2 (voorbeeld)",
  roomDesc: "Beschrijving op te stellen met de eigenaar: bed, badkamer, uitzicht, terras.",
  from: "Prijs:", tbc: "te bevestigen", pick: "Deze kamer reserveren",
  pricesEyebrow: "Prijzen", pricesTitle: "Prijs per nacht",
  thRoom: "Kamer", thWeek: "Week", thWeekend: "Weekend",
  pricesNote: "Ontbijt, toeristenbelasting en annuleringsvoorwaarden: te bevestigen.",
  mapEyebrow: "Ligging", mapTitle: "Rue Adolphe Sax 52, Dinant",
  mapNote: "Schematisch plan, niet op schaal. De echte interactieve kaart is nog niet gebouwd.",
  mapCap: "Posities zijn indicatief — te vervangen door een echte kaart (OpenStreetMap of Google Maps).",
  openMap: "Adres openen in OpenStreetMap",
  revEyebrow: "Reviews van gasten", revTitle: "op 5 · 28 Google-reviews",
  revNote: "Score te controleren. Echte reviews worden met toestemming van de eigenaar van Google overgenomen; hier is niets verzonnen.",
  revPh: "[Echte Google-review invoegen]", revAuthor: "Voornaam gast · datum",
  bookEyebrow: "Direct reserveren", bookTitle: "Reserveringsaanvraag",
  bookNote: "Reserveer direct, zonder platformcommissie. De eigenaar bevestigt per e-mail.",
  fIn: "Aankomst", fOut: "Vertrek", fRoom: "Kamer", fGuests: "Personen", noPref: "Geen voorkeur",
  fName: "Naam", fEmail: "E-mail", fMsg: "Bericht (optioneel)", send: "Aanvraag versturen",
  formNote: "Demo: het formulier verstuurt niets (not built).",
  doneTitle: "Bedankt, uw aanvraag is klaar.",
  doneNote: "Demo: er is geen aanvraag verstuurd. Op de echte site krijgt de eigenaar een e-mail.",
  again: "Nieuwe aanvraag",
  footNote: "Telefoon en e-mail van de eigenaar: te bevestigen.",
  credit: "Prototype door Haythem Aljane — pakket « Bedrijfswebsite » vanaf € 590: tot 5 pagina's, 2 talen, formulier, WhatsApp en kaart.",
  wa: "WhatsApp"
};
const MSG = {
  fr: {
    missing: "Merci de remplir : ",
    dates: "La date de départ doit être après la date d'arrivée.",
    email: "Adresse e-mail non valide.",
    summary: (d) => `${d.room} · du ${d.in} au ${d.out} · ${d.guests} pers. · au nom de ${d.name}`,
    wa: "WhatsApp : pas encore relié (not built). Le numéro du propriétaire est à confirmer."
  },
  nl: {
    missing: "Vul in: ",
    dates: "De vertrekdatum moet na de aankomstdatum liggen.",
    email: "Ongeldig e-mailadres.",
    summary: (d) => `${d.room} · van ${d.in} tot ${d.out} · ${d.guests} pers. · op naam van ${d.name}`,
    wa: "WhatsApp: nog niet gekoppeld (not built). Nummer van de eigenaar te bevestigen."
  }
};

const FR = {};
document.querySelectorAll("[data-i18n]").forEach((el) => {
  if (!(el.dataset.i18n in FR)) FR[el.dataset.i18n] = el.textContent;
});
let lang = "fr";

function setLang(l) {
  lang = l;
  const dict = l === "nl" ? NL : FR;
  document.documentElement.lang = l;
  document.querySelectorAll("[data-i18n]").forEach((el) => {
    const v = dict[el.dataset.i18n];
    if (v) el.textContent = v;
  });
  document.querySelectorAll(".lang-btn").forEach((b) =>
    b.setAttribute("aria-pressed", String(b.dataset.lang === l)));
  if (typeof renderSummary === "function") renderSummary();
}
document.querySelectorAll(".lang-btn").forEach((b) =>
  b.addEventListener("click", () => setLang(b.dataset.lang)));

// Room pick -> prefill form
const form = document.getElementById("bookForm");
document.querySelectorAll(".pick").forEach((b) =>
  b.addEventListener("click", () => {
    form.room.value = b.dataset.room;
    document.getElementById("reserver").scrollIntoView();
    form.in.focus({ preventScroll: true });
  }));

// Form submit (front-end only)
const fmt = (v) => v.split("-").reverse().join("/");
let last = null;
function renderSummary() {
  if (!last) return;
  document.getElementById("doneSummary").textContent = MSG[lang].summary({
    ...last, room: form.room.options[form.room.selectedIndex].textContent });
}
const err = document.getElementById("err");
const done = document.getElementById("done");
form.addEventListener("submit", (e) => {
  e.preventDefault();
  const m = MSG[lang];
  const missing = [...form.querySelectorAll("[required]")]
    .filter((f) => !f.value.trim())
    .map((f) => f.closest("label").querySelector("span").textContent);
  let msg = "";
  if (missing.length) msg = m.missing + missing.join(", ");
  else if (form.out.value <= form.in.value) msg = m.dates;
  else if (!form.email.checkValidity()) msg = m.email;
  if (msg) { err.textContent = msg; err.hidden = false; return; }
  err.hidden = true;
  last = { in: fmt(form.in.value), out: fmt(form.out.value), guests: form.guests.value, name: form.fullname.value };
  renderSummary();
  form.hidden = true;
  done.hidden = false;
  done.focus();
});
document.getElementById("again").addEventListener("click", () => {
  form.reset(); last = null; done.hidden = true; form.hidden = false; form.in.focus();
});

// WhatsApp (not built)
const toast = document.getElementById("toast");
let t;
document.getElementById("wa").addEventListener("click", () => {
  toast.textContent = MSG[lang].wa;
  toast.hidden = false;
  clearTimeout(t);
  t = setTimeout(() => (toast.hidden = true), 4000);
});
